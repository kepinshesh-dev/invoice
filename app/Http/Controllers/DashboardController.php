<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_invoices' => Invoice::count(),
            'total_clients' => Client::count(),
            'paid_invoices' => Invoice::where('status', 'paid')->count(),
            'pending_invoices' => Invoice::whereIn('status', ['draft', 'sent'])->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total_amount'),
        ];

        $recentInvoices = Invoice::with('client')
            ->latest()
            ->take(5)
            ->get();

        // Get monthly revenue data for chart
        $monthlyRevenueData = Invoice::where('status', 'paid')
            ->selectRaw('MONTH(issue_date) as month, YEAR(issue_date) as year, SUM(total_amount) as revenue')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Prepare chart data
        $labels = [];
        $data = [];
        
        // Create month labels and data for 2024
        $revenueMap = [];
        foreach ($monthlyRevenueData as $item) {
            $monthKey = $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
            $revenueMap[$monthKey] = $item->revenue;
        }
        
        // Generate all months in 2024
        for ($month = 1; $month <= 12; $month++) {
            $monthKey = '2024-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            $labels[] = date('M Y', mktime(0, 0, 0, $month, 1, 2024));
            $data[] = (float) ($revenueMap[$monthKey] ?? 0);
        }

        $monthlyRevenueData = [
            'labels' => $labels,
            'data' => $data
        ];

        return view('dashboard-modern', compact('stats', 'recentInvoices', 'monthlyRevenueData'));
    }

    public function reports(Request $request): View
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // Base query for filtered data
        $baseQuery = Invoice::where('status', 'paid');
        
        if ($startDate) {
            $baseQuery->whereDate('issue_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $baseQuery->whereDate('issue_date', '<=', $endDate);
        }
        
        $monthlyRevenue = $baseQuery
            ->selectRaw('MONTH(issue_date) as month, YEAR(issue_date) as year, SUM(total_amount) as revenue')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $statusBreakdown = Invoice::selectRaw('status, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('status')
            ->get();

        // Use a fresh query for total revenue to avoid selectRaw conflicts
        $totalRevenueQuery = Invoice::where('status', 'paid');
        
        if ($startDate) {
            $totalRevenueQuery->whereDate('issue_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $totalRevenueQuery->whereDate('issue_date', '<=', $endDate);
        }
        
        $totalRevenue = $totalRevenueQuery->sum('total_amount');

        // Prepare chart data for revenue trend
        $revenueLabels = [];
        $revenueData = [];
        
        // Create month labels and data for 2024
        $revenueMap = [];
        foreach ($monthlyRevenue as $item) {
            $monthKey = $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
            $revenueMap[$monthKey] = $item->revenue;
        }
        
        // Generate all months in 2024
        for ($month = 1; $month <= 12; $month++) {
            $monthKey = '2024-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            $revenueLabels[] = date('M Y', mktime(0, 0, 0, $month, 1, 2024));
            $revenueData[] = (float) ($revenueMap[$monthKey] ?? 0);
        }

        $revenueChartData = [
            'labels' => $revenueLabels,
            'data' => $revenueData
        ];

        // Prepare status chart data
        $statusLabels = [];
        $statusData = [];
        $statusColors = [
            'paid' => 'rgb(34, 197, 94)',
            'sent' => 'rgb(59, 130, 246)', 
            'draft' => 'rgb(156, 163, 175)',
            'overdue' => 'rgb(239, 68, 68)'
        ];

        foreach ($statusBreakdown as $status) {
            $statusLabels[] = ucfirst($status->status);
            $statusData[] = $status->count;
        }

        $statusChartData = [
            'labels' => $statusLabels,
            'data' => $statusData,
            'colors' => array_map(function($status) use ($statusColors) {
                return $statusColors[$status] ?? 'rgb(156, 163, 175)';
            }, array_column($statusBreakdown->toArray(), 'status'))
        ];

        return view('reports-modern', compact('monthlyRevenue', 'statusBreakdown', 'totalRevenue', 'revenueChartData', 'statusChartData'));
    }

    public function exportReport(Request $request): StreamedResponse
    {
        $type = $request->get('type', 'csv');
        
        if ($type === 'csv') {
            return $this->exportCsv();
        } elseif ($type === 'excel') {
            return $this->exportExcel();
        }
        
        abort(404, 'Export type not supported');
    }

    private function exportCsv(): StreamedResponse
    {
        $invoices = Invoice::with('client')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="invoices_report_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Invoice Number',
                'Client Name',
                'Client Email',
                'Issue Date',
                'Due Date',
                'Status',
                'Total Amount',
                'Notes'
            ]);

            // CSV Data
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->client->name,
                    $invoice->client->email,
                    $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d') : '',
                    $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '',
                    ucfirst($invoice->status),
                    $invoice->total_amount,
                    $invoice->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel(): StreamedResponse
    {
        $invoices = Invoice::with('client')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="invoices_report_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');
            
            // Excel-style CSV with BOM for proper UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // CSV Header
            fputcsv($file, [
                'Invoice Number',
                'Client Name',
                'Client Email',
                'Issue Date',
                'Due Date',
                'Status',
                'Total Amount (IDR)',
                'Notes'
            ]);

            // CSV Data
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->client->name,
                    $invoice->client->email,
                    $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d') : '',
                    $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '',
                    ucfirst($invoice->status),
                    'Rp ' . number_format((float) $invoice->total_amount, 0, ',', '.'),
                    $invoice->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
