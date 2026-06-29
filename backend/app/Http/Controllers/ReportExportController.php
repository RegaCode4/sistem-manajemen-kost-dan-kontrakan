<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function pdf(Request $request): Response
    {
        [$from, $to] = $this->range($request);

        $pdf = Pdf::loadView('pdf.report', [
            'from' => $from,
            'to' => $to,
            'summary' => $this->reports->financialSummary($from, $to),
            'expensesByCategory' => $this->reports->expensesByCategory($from, $to),
            'settings' => Setting::allMerged(),
        ]);

        return $pdf->download('laporan-keuangan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    public function excel(Request $request): StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $summary = $this->reports->financialSummary($from, $to);
        $byCategory = $this->reports->expensesByCategory($from, $to);

        $filename = 'laporan-keuangan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($from, $to, $summary, $byCategory) {
            $out = fopen('php://output', 'w');

            if ($out === false) {
                return;
            }

            // BOM for Excel UTF-8 compatibility.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Laporan Keuangan']);
            fputcsv($out, ['Periode', $from->format('d/m/Y').' - '.$to->format('d/m/Y')]);
            fputcsv($out, []);
            fputcsv($out, ['Ringkasan', 'Jumlah (Rp)']);
            fputcsv($out, ['Pendapatan Sewa', $summary['rent_income']]);
            fputcsv($out, ['Pendapatan Deposit', $summary['deposit_income']]);
            fputcsv($out, ['Total Pendapatan', $summary['total_income']]);
            fputcsv($out, ['Total Pengeluaran', $summary['expenses']]);
            fputcsv($out, ['Laba Bersih', $summary['net_profit']]);
            fputcsv($out, []);
            fputcsv($out, ['Pengeluaran per Kategori', 'Jumlah (Rp)']);
            foreach ($byCategory as $row) {
                fputcsv($out, [$row['category'], $row['total']]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function range(Request $request): array
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->string('from')->toString())->startOfDay()
            : Carbon::now()->startOfMonth();

        $to = $request->filled('to')
            ? Carbon::parse($request->string('to')->toString())->endOfDay()
            : Carbon::now()->endOfMonth();

        return [$from, $to];
    }
}
