@extends('layouts.app-modern')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Invoice Details</h1>
            <p class="text-gray-600 mt-1">View and manage invoice information</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('invoices.edit', $invoice) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit Invoice
            </a>
            <a href="{{ route('invoices.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Invoices
            </a>
        </div>
    </div>

    <!-- Invoice Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-invoice text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">{{ $invoice->invoice_number }}</h2>
                        <p class="text-sm text-gray-600">Invoice #{{ $invoice->id }}</p>
                    </div>
                </div>
                <div>
                    @if($invoice->status === 'paid')
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Paid
                        </span>
                    @elseif($invoice->status === 'sent')
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-paper-plane mr-1"></i>
                            Sent
                        </span>
                    @elseif($invoice->status === 'overdue')
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Overdue
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                            <i class="fas fa-clock mr-1"></i>
                            {{ ucfirst($invoice->status) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-6">
            <!-- Invoice Details Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Client Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user-tie mr-2 text-blue-600"></i>
                        Bill To
                    </h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900">{{ $invoice->client->name }}</h4>
                        @if($invoice->client->company)
                            <p class="text-sm text-gray-600">{{ $invoice->client->company }}</p>
                        @endif
                        @if($invoice->client->email)
                            <p class="text-sm text-gray-600">{{ $invoice->client->email }}</p>
                        @endif
                        @if($invoice->client->phone)
                            <p class="text-sm text-gray-600">{{ $invoice->client->phone }}</p>
                        @endif
                        @if($invoice->client->address)
                            <p class="text-sm text-gray-600">{{ $invoice->client->address }}</p>
                        @endif
                    </div>
                </div>

                <!-- Invoice Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                        Invoice Information
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Invoice Number:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $invoice->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Issue Date:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Due Date:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        @if($invoice->due_date && \Carbon\Carbon::parse($invoice->due_date)->isPast() && $invoice->status !== 'paid')
                            <div class="flex justify-between">
                                <span class="text-sm text-red-600">Overdue:</span>
                                <span class="text-sm font-medium text-red-600">{{ \Carbon\Carbon::parse($invoice->due_date)->diffForHumans() }}</span>
                            </div>
                        @endif
                        @if($invoice->notes)
                            <div class="pt-3 border-t border-gray-200">
                                <span class="text-sm text-gray-600">Notes:</span>
                                <p class="text-sm text-gray-900 mt-1">{{ $invoice->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Line Items Table -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-list-alt mr-2 text-blue-600"></i>
                    Line Items
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($invoice->items as $item)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $item->description }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ number_format($item->quantity, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Rp {{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-sm font-medium text-gray-900 text-right">Subtotal:</td>
                                <td class="px-6 py-3 text-sm font-medium text-gray-900">Rp {{ number_format($invoice->items->sum(function($item) { return $item->quantity * $item->unit_price; }), 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-3 text-sm font-medium text-gray-900 text-right">Total:</td>
                                <td class="px-6 py-3 text-lg font-bold text-gray-900">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:justify-end sm:items-center space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-gray-200">
                <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Are you sure you want to delete this invoice? This action cannot be undone.');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-red-300 rounded-lg text-sm font-medium text-red-700 bg-white hover:bg-red-50 transition-colors">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Invoice
                    </button>
                </form>
                
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class="fas fa-print mr-2"></i>
                    Print Invoice
                </button>
                
                <a href="{{ route('invoices.edit', $invoice) }}" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Invoice
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
    
    .bg-white {
        box-shadow: none !important;
        border: 1px solid #000 !important;
    }
    
    .bg-gradient-to-r {
        background: white !important;
    }
}
</style>
@endsection
