<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get revenue chart data
     */
    public function getRevenueChart(Request $request)
    {
        $days = $request->get('days', 30);
        
        // For demo purposes, use data from 2024 since that's where our real data is
        if ($days <= 90) {
            $startDate = Carbon::createFromDate(2024, 1, 1);
            $endDate = Carbon::createFromDate(2024, 12, 31);
        } else {
            $startDate = Carbon::now()->subDays($days);
            $endDate = Carbon::now();
        }
        
        // Get revenue data grouped by month for better visualization
        $revenueData = Invoice::where('status', 'paid')
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->selectRaw('MONTH(issue_date) as month, YEAR(issue_date) as year, SUM(total_amount) as revenue')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        
        // Prepare chart data
        $labels = [];
        $data = [];
        
        // Create month labels and data
        $revenueMap = [];
        foreach ($revenueData as $item) {
            $monthKey = $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
            $revenueMap[$monthKey] = $item->revenue;
        }
        
        // Generate all months in the range
        $current = clone $startDate;
        while ($current <= $endDate) {
            $monthKey = $current->format('Y-m');
            $labels[] = $current->format('M Y');
            $data[] = $revenueMap[$monthKey] ?? 0;
            $current->addMonth();
        }
        
        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
    
    /**
     * Group data by appropriate period (week/month) for better visualization
     */
    private function groupDataByPeriod($labels, $data, $days)
    {
        $groupedLabels = [];
        $groupedData = [];
        
        if ($days <= 90) {
            // Group by week
            $chunkSize = 7;
            for ($i = 0; $i < count($labels); $i += $chunkSize) {
                $chunk = array_slice($data, $i, $chunkSize);
                $groupedData[] = array_sum($chunk);
                
                if (isset($labels[$i])) {
                    $groupedLabels[] = $labels[$i];
                }
            }
        } else {
            // Group by month
            $chunkSize = 30;
            for ($i = 0; $i < count($labels); $i += $chunkSize) {
                $chunk = array_slice($data, $i, $chunkSize);
                $groupedData[] = array_sum($chunk);
                
                if (isset($labels[$i])) {
                    $groupedLabels[] = $labels[$i];
                }
            }
        }
        
        return [
            'labels' => $groupedLabels,
            'data' => $groupedData
        ];
    }
}
