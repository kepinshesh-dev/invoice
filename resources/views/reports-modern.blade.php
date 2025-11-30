@extends('layouts.app-modern')

@section('content')
<style>
    .progress-bar-0 { width: 0%; }
    .progress-bar-1 { width: 1%; }
    .progress-bar-2 { width: 2%; }
    .progress-bar-3 { width: 3%; }
    .progress-bar-4 { width: 4%; }
    .progress-bar-5 { width: 5%; }
    .progress-bar-6 { width: 6%; }
    .progress-bar-7 { width: 7%; }
    .progress-bar-8 { width: 8%; }
    .progress-bar-9 { width: 9%; }
    .progress-bar-10 { width: 10%; }
    .progress-bar-11 { width: 11%; }
    .progress-bar-12 { width: 12%; }
    .progress-bar-13 { width: 13%; }
    .progress-bar-14 { width: 14%; }
    .progress-bar-15 { width: 15%; }
    .progress-bar-16 { width: 16%; }
    .progress-bar-17 { width: 17%; }
    .progress-bar-18 { width: 18%; }
    .progress-bar-19 { width: 19%; }
    .progress-bar-20 { width: 20%; }
    .progress-bar-21 { width: 21%; }
    .progress-bar-22 { width: 22%; }
    .progress-bar-23 { width: 23%; }
    .progress-bar-24 { width: 24%; }
    .progress-bar-25 { width: 25%; }
    .progress-bar-26 { width: 26%; }
    .progress-bar-27 { width: 27%; }
    .progress-bar-28 { width: 28%; }
    .progress-bar-29 { width: 29%; }
    .progress-bar-30 { width: 30%; }
    .progress-bar-31 { width: 31%; }
    .progress-bar-32 { width: 32%; }
    .progress-bar-33 { width: 33%; }
    .progress-bar-34 { width: 34%; }
    .progress-bar-35 { width: 35%; }
    .progress-bar-36 { width: 36%; }
    .progress-bar-37 { width: 37%; }
    .progress-bar-38 { width: 38%; }
    .progress-bar-39 { width: 39%; }
    .progress-bar-40 { width: 40%; }
    .progress-bar-41 { width: 41%; }
    .progress-bar-42 { width: 42%; }
    .progress-bar-43 { width: 43%; }
    .progress-bar-44 { width: 44%; }
    .progress-bar-45 { width: 45%; }
    .progress-bar-46 { width: 46%; }
    .progress-bar-47 { width: 47%; }
    .progress-bar-48 { width: 48%; }
    .progress-bar-49 { width: 49%; }
    .progress-bar-50 { width: 50%; }
    .progress-bar-51 { width: 51%; }
    .progress-bar-52 { width: 52%; }
    .progress-bar-53 { width: 53%; }
    .progress-bar-54 { width: 54%; }
    .progress-bar-55 { width: 55%; }
    .progress-bar-56 { width: 56%; }
    .progress-bar-57 { width: 57%; }
    .progress-bar-58 { width: 58%; }
    .progress-bar-59 { width: 59%; }
    .progress-bar-60 { width: 60%; }
    .progress-bar-61 { width: 61%; }
    .progress-bar-62 { width: 62%; }
    .progress-bar-63 { width: 63%; }
    .progress-bar-64 { width: 64%; }
    .progress-bar-65 { width: 65%; }
    .progress-bar-66 { width: 66%; }
    .progress-bar-67 { width: 67%; }
    .progress-bar-68 { width: 68%; }
    .progress-bar-69 { width: 69%; }
    .progress-bar-70 { width: 70%; }
    .progress-bar-71 { width: 71%; }
    .progress-bar-72 { width: 72%; }
    .progress-bar-73 { width: 73%; }
    .progress-bar-74 { width: 74%; }
    .progress-bar-75 { width: 75%; }
    .progress-bar-76 { width: 76%; }
    .progress-bar-77 { width: 77%; }
    .progress-bar-78 { width: 78%; }
    .progress-bar-79 { width: 79%; }
    .progress-bar-80 { width: 80%; }
    .progress-bar-81 { width: 81%; }
    .progress-bar-82 { width: 82%; }
    .progress-bar-83 { width: 83%; }
    .progress-bar-84 { width: 84%; }
    .progress-bar-85 { width: 85%; }
    .progress-bar-86 { width: 86%; }
    .progress-bar-87 { width: 87%; }
    .progress-bar-88 { width: 88%; }
    .progress-bar-89 { width: 89%; }
    .progress-bar-90 { width: 90%; }
    .progress-bar-91 { width: 91%; }
    .progress-bar-92 { width: 92%; }
    .progress-bar-93 { width: 93%; }
    .progress-bar-94 { width: 94%; }
    .progress-bar-95 { width: 95%; }
    .progress-bar-96 { width: 96%; }
    .progress-bar-97 { width: 97%; }
    .progress-bar-98 { width: 98%; }
    .progress-bar-99 { width: 99%; }
    .progress-bar-100 { width: 100%; }
</style>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Reports & Analytics</h1>
            <p class="text-gray-600 mt-1">Track your business performance and financial insights</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <!-- Date Range Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class="fas fa-calendar mr-2"></i>
                    Date Range
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </button>
                
                <div x-show="open" @click.away="open = false" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-56 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                    <form method="GET" action="{{ route('reports') }}" class="p-4">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            </div>
                            <div class="flex space-x-2">
                                <button type="submit" class="flex-1 inline-flex justify-center items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-filter mr-1"></i>
                                    Apply
                                </button>
                                <a href="{{ route('reports') }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-times mr-1"></i>
                                    Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Export Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class="fas fa-download mr-2"></i>
                    Export Report
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </button>
                
                <div x-show="open" @click.away="open = false" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                    <div class="py-1">
                        <a href="{{ route('reports.export', ['type' => 'csv']) }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-csv mr-2 text-green-600"></i>
                            Export as CSV
                        </a>
                        <a href="{{ route('reports.export', ['type' => 'excel']) }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-excel mr-2 text-green-600"></i>
                            Export as Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-coins text-2xl"></i>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up mr-1"></i>
                    12.5%
                </span>
            </div>
            <div>
                <p class="text-blue-100 text-sm">Total Revenue</p>
                <p class="text-3xl font-bold mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="text-blue-100 text-xs mt-2">All time</p>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up mr-1"></i>
                    8.3%
                </span>
            </div>
            <div>
                <p class="text-green-100 text-sm">Growth Rate</p>
                <p class="text-3xl font-bold mt-1">+24.8%</p>
                <p class="text-green-100 text-xs mt-2">vs last month</p>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up mr-1"></i>
                    15.2%
                </span>
            </div>
            <div>
                <p class="text-purple-100 text-sm">Active Clients</p>
                <p class="text-3xl font-bold mt-1">{{ \App\Models\Client::whereHas('invoices', function($q) { $q->whereMonth('created_at', now()->month); })->count() }}</p>
                <p class="text-purple-100 text-xs mt-2">This month</p>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-file-invoice text-2xl"></i>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up mr-1"></i>
                    6.7%
                </span>
            </div>
            <div>
                <p class="text-yellow-100 text-sm">Avg Invoice Value</p>
                <p class="text-3xl font-bold mt-1">Rp {{ number_format(\App\Models\Invoice::avg('total_amount'), 0, ',', '.') }}</p>
                <p class="text-yellow-100 text-xs mt-2">Per invoice</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" data-revenue-chart="{{ json_encode($revenueChartData) }}" data-status-chart="{{ json_encode($statusChartData) }}">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Revenue Overview</h3>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Last 6 months</option>
                    <option>Last 12 months</option>
                    <option>This year</option>
                </select>
            </div>
            <div class="h-64">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>

        <!-- Invoice Status Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Invoice Status</h3>
                <button class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    View Details
                </button>
            </div>
            <div class="h-64">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Revenue -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Monthly Revenue</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Month</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoices</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Growth</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $monthlyRevenue = \App\Models\Invoice::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_amount) as revenue, COUNT(*) as count')
                                ->groupBy('month')
                                ->orderBy('month', 'desc')
                                ->take(6)
                                ->get()
                                ->reverse();
                        @endphp
                        @forelse ($monthlyRevenue as $data)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ \Carbon\Carbon::createFromFormat('Y-m', $data->month)->format('M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp {{ number_format($data->revenue, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $data->count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @php
                                        $prevRevenue = $monthlyRevenue->where('month', \Carbon\Carbon::createFromFormat('Y-m', $data->month)->subMonth()->format('Y-m'))->first();
                                        $growth = $prevRevenue ? (($data->revenue - $prevRevenue->revenue) / $prevRevenue->revenue) * 100 : 0;
                                    @endphp
                                    @if($growth > 0)
                                        <span class="text-green-600 font-medium">
                                            <i class="fas fa-arrow-up mr-1"></i>
                                            {{ number_format($growth, 1) }}%
                                        </span>
                                    @elseif($growth < 0)
                                        <span class="text-red-600 font-medium">
                                            <i class="fas fa-arrow-down mr-1"></i>
                                            {{ number_format(abs($growth), 1) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-600">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No revenue data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Clients -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Top Clients</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoices</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $topClients = \App\Models\Client::withSum('invoices', 'total_amount')
                                ->withCount('invoices')
                                ->orderBy('invoices_sum_total_amount', 'desc')
                                ->take(5)
                                ->get();
                        @endphp
                        @forelse ($topClients as $client)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-xs font-medium text-blue-600">{{ substr($client->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-gray-900">{{ $client->name }}</span>
                                            @if($client->company)
                                                <p class="text-xs text-gray-500">{{ $client->company }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($client->invoices_sum_total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $client->invoices_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No client data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @php
                    $recentInvoices = \App\Models\Invoice::with('client')
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp
                @forelse ($recentInvoices as $invoice)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-file-invoice text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $invoice->invoice_number }}</p>
                                <p class="text-sm text-gray-600">{{ $invoice->client->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</p>
                            <p class="text-sm text-gray-600">{{ $invoice->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="ml-4">
                            @switch($invoice->status)
                                @case('paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> Paid
                                    </span>
                                    @break
                                @case('sent')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-paper-plane mr-1"></i> Sent
                                    </span>
                                    @break
                                @case('overdue')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Overdue
                                    </span>
                                    @break
                                @default
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-edit mr-1"></i> Draft
                                    </span>
                                    @break
                            @endswitch
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                        <p>No recent activity</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- Charts Implementation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Reports charts script loaded');
    
    // Get chart data from data attributes
    const chartsContainer = document.querySelector('[data-revenue-chart]');
    if (!chartsContainer) {
        console.error('Charts container not found!');
        return;
    }
    
    // Parse JSON from data attributes
    const revenueData = JSON.parse(chartsContainer.dataset.revenueChart);
    const statusData = JSON.parse(chartsContainer.dataset.statusChart);
    
    console.log('Revenue chart data:', revenueData);
    console.log('Status chart data:', statusData);
    
    // Revenue Trend Chart
    const revenueCtx = document.getElementById('revenueTrendChart');
    if (revenueCtx) {
        
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.labels,
                datasets: [{
                    label: 'Revenue',
                    data: revenueData.data,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 1,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Revenue: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            },
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                                } else {
                                    return 'Rp ' + value;
                                }
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 750,
                    easing: 'easeInOutQuart'
                }
            }
        });
        
        console.log('Revenue chart initialized successfully');
    }
    
    // Status Chart (Pie Chart)
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.data,
                    backgroundColor: statusData.colors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 750,
                    easing: 'easeInOutQuart'
                }
            }
        });
        
        console.log('Status chart initialized successfully');
    }
});
</script>

@endsection
