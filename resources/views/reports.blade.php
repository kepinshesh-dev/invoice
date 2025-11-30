@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reports & Analytics</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">View detailed reports and analytics for your invoice system.</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Invoices</dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ \App\Models\Invoice::count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Revenue</dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">${{ number_format(\App\Models\Invoice::where('status', 'paid')->sum('total_amount'), 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Clients</dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ \App\Models\Client::count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Pending Invoices</dt>
                            <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ \App\Models\Invoice::whereIn('status', ['draft', 'sent'])->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Monthly Revenue Chart -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Monthly Revenue</h2>
            @if($monthlyRevenue->count() > 0)
                <div class="space-y-4">
                    @foreach($monthlyRevenue as $data)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-600 dark:text-gray-400">
                                    {{ \Carbon\Carbon::create()->month($data->month)->format('F') }}
                                </span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                ${{ number_format($data->revenue, 2) }}
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            @php
                                $widthPercent = $monthlyRevenue->max('revenue') > 0 ? round(($data->revenue / $monthlyRevenue->max('revenue')) * 100, 1) : 0;
                            @endphp
                            <div class="bg-blue-500 h-2 rounded-full" style="--dynamic-width: {{ $widthPercent }}%; width: var(--dynamic-width);"></div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500 dark:text-gray-400">No revenue data available</p>
                </div>
            @endif
        </div>

        <!-- Status Breakdown -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Invoice Status Breakdown</h2>
            @if($statusBreakdown->count() > 0)
                <div class="space-y-4">
                    @foreach($statusBreakdown as $status)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                            @php
                                $indicatorClass = 'w-3 h-3 rounded-full mr-3';
                                if($status->status == 'paid') $indicatorClass .= ' bg-green-500';
                                elseif($status->status == 'sent') $indicatorClass .= ' bg-blue-500';
                                elseif($status->status == 'overdue') $indicatorClass .= ' bg-red-500';
                                else $indicatorClass .= ' bg-gray-500';
                            @endphp
                            <div class="{{ $indicatorClass }}"></div>
                                <span class="text-sm text-gray-600 dark:text-gray-400 capitalize">
                                    {{ $status->status }} ({{ $status->count }})
                                </span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                ${{ number_format($status->total, 2) }}
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            @php
                                $bgColor = 'bg-gray-500';
                                if($status->status == 'paid') $bgColor = 'bg-green-500';
                                elseif($status->status == 'sent') $bgColor = 'bg-blue-500';
                                elseif($status->status == 'overdue') $bgColor = 'bg-red-500';
                                
                                $widthPercent = $statusBreakdown->sum('total') > 0 ? round(($status->total / $statusBreakdown->sum('total')) * 100, 1) : 0;
                            @endphp
                            <div class="{{ $bgColor }} h-2 rounded-full" style="--dynamic-width: {{ $widthPercent }}%; width: var(--dynamic-width);"></div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500 dark:text-gray-400">No invoice data available</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Detailed Tables -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Top Clients by Revenue -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Top Clients by Revenue</h2>
            <div class="overflow-hidden">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="text-left py-2 text-sm font-medium text-gray-700 dark:text-gray-300">Client</th>
                            <th class="text-right py-2 text-sm font-medium text-gray-700 dark:text-gray-300">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $topClients = \App\Models\Client::withCount(['invoices' => function($query) {
                                $query->where('status', 'paid');
                            }])->withSum(['invoices' => function($query) {
                                $query->where('status', 'paid');
                            }], 'total_amount')
                            ->orderByDesc('invoices_sum_total_amount')
                            ->limit(5)
                            ->get();
                        @endphp
                        @if($topClients->count() > 0)
                            @foreach($topClients as $client)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-2 text-sm text-gray-900 dark:text-white">{{ $client->name }}</td>
                                    <td class="py-2 text-sm text-right text-gray-900 dark:text-white">
                                        ${{ number_format($client->invoices_sum_total_amount ?? 0, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="2" class="py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    No client data available
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Recent Activity</h2>
            <div class="space-y-3">
                @php
                    $recentInvoices = \App\Models\Invoice::with('client')
                        ->latest()
                        ->limit(5)
                        ->get();
                @endphp
                @if($recentInvoices->count() > 0)
                    @foreach($recentInvoices as $invoice)
                        <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
                            <div class="flex items-center">
                                @php
                                    $dotColor = 'bg-gray-500';
                                    if($invoice->status == 'paid') $dotColor = 'bg-green-500';
                                    elseif($invoice->status == 'sent') $dotColor = 'bg-blue-500';
                                    elseif($invoice->status == 'overdue') $dotColor = 'bg-red-500';
                                @endphp
                                <div class="w-2 h-2 {{ $dotColor }} rounded-full mr-3"></div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $invoice->invoice_number }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $invoice->client->name }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    ${{ number_format($invoice->total_amount ?? 0, 2) }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $invoice->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400">No recent activity</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
