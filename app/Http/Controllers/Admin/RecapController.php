<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RecapController extends Controller
{
    private const STATUS_LABELS = [
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Disetujui',
        'returned' => 'Sudah Diambil',
        'rejected' => 'Ditolak',
    ];

    /**
     * Validasi seluruh parameter filter rekapitulasi.
     */
    private function validatedFilters(Request $request): array
    {
        $rules = [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:pending,verified,returned,rejected'],
            'type' => ['nullable', 'in:lost,found'],
        ];

        // Jika tanggal mulai diisi, tanggal sampai tidak boleh lebih awal.
        if (is_string($request->input('from')) && $request->filled('from')) {
            $rules['to'][] = 'after_or_equal:from';
        }

        return $request->validate($rules);
    }

    /**
     * Membuat query berdasarkan filter yang sudah divalidasi.
     *
     * Filter status dapat dinonaktifkan untuk kebutuhan statistik.
     */
    private function filtered(array $filters, bool $include_status = true)
    {
        return Report::with('category')
            ->when($filters['from'] ?? null, fn ($q, $from) =>
                $q->whereDate('event_date', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) =>
                $q->whereDate('event_date', '<=', $to))
            ->when($filters['category_id'] ?? null, fn ($q, $category_id) =>
                $q->where('category_id', $category_id))
            ->when($include_status ? ($filters['status'] ?? null) : null, fn ($q, $status) =>
                $q->where('status', $status))
            ->when($filters['type'] ?? null, fn ($q, $type) =>
                $q->where('type', $type));
    }

    public function index(Request $request)
    {
        // Validasi filter cukup dilakukan satu kali.
        $filters = $this->validatedFilters($request);

        // Query tabel menggunakan seluruh filter, termasuk status.
        $query = $this->filtered($filters);

        // Query statistik mengabaikan filter status.
        $summary_query = $this->filtered($filters, include_status: false);

        $reports = (clone $query)->latest()->paginate(15)->withQueryString();

        // Statistik dihitung berdasarkan tanggal, kategori, dan jenis laporan.
        $summary = [
            'total' => (clone $summary_query)->count(),
            'pending' => (clone $summary_query)->where('status', 'pending')->count(),
            'verified' => (clone $summary_query)->where('status', 'verified')->count(),
            'returned' => (clone $summary_query)->where('status', 'returned')->count(),
            'rejected' => (clone $summary_query)->where('status', 'rejected')->count(),
        ];

        $categories = Category::orderBy('name')->get();

        return view('admin.recap.index', compact('reports', 'summary', 'categories'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        $rows = $this->filtered($filters)->latest()->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Kode', 'Jenis', 'Nama Barang', 'Kategori', 'Pelapor', 'Kontak', 'Lokasi', 'Tanggal Kejadian', 'Status']);

            foreach ($rows as $r) {
                fputcsv($out, [
                    $this->safe($r->code),
                    $r->type === 'lost' ? 'Hilang' : 'Temuan',
                    $this->safe($r->item_name),
                    $this->safe($r->category?->name),
                    $this->safe($r->reporter_name),
                    $this->safe($r->reporter_phone, isPhone: true),
                    $this->safe($r->location),
                    $r->event_date?->format('Y-m-d'),
                    self::STATUS_LABELS[$r->status] ?? $r->status,
                ]);
            }

            fclose($out);
        }, 'rekap-lost-found-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Mencegah CSV injection.
     */
    private function safe(mixed $value, bool $isPhone = false): string
    {
        $text = (string) $value;

        if ($isPhone && preg_match('/^\+?[0-9\s\-()]+$/', $text)) {
            return $text;
        }

        return preg_match('/^[\s=+\-@]/', $text) ? "'" . $text : $text;
    }
}
