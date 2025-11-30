@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invoice #{{ $invoice->invoice_number }}</h1>
        <div class="space-x-3">
            <a href="{{ route('invoices.edit', $invoice) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                Edit
            </a>
            <a href="{{ route('invoices.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                Back to Invoices
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <!-- Invoice Header -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Bill To:</h3>
                    <div class="text-gray-600 dark:text-gray-300">
                        <p class="font-semibold">{{ $invoice->client->name }}</p>
                        @if($invoice->client->company)
                            <p>{{ $invoice->client->company }}</p>
                        @endif
                        @if($invoice->client->email)
                            <p>{{ $invoice->client->email }}</p>
                        @endif
                        @if($invoice->client->phone)
                            <p>{{ $invoice->client->phone }}</p>
                        @endif
                        @if($invoice->client->address)
                            <p>{{ $invoice->client->address }}</p>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Invoice Details:</h3>
                    <div class="text-gray-600 dark:text-gray-300 space-y-1">
                        <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
                        <p><strong>Issue Date:</strong> {{ $invoice->issue_date->format('M d, Y') }}</p>
                        <p><strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}</p>
                        <p>
                            <strong>Status:</strong>
                            @if($invoice->status == 'paid')
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Paid
                                </span>
                            @elseif($invoice->status == 'sent')
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Sent
                                </span>
                            @elseif($invoice->status == 'overdue')
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Overdue
                                </span>
                            @else
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice Items -->
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Items</h3>
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="text-left py-2 text-sm font-medium text-gray-700 dark:text-gray-300">Description</th>
                        <th class="text-center py-2 text-sm font-medium text-gray-700 dark:text-gray-300">Quantity</th>
                        <th class="text-right py-2 text-sm font-medium text-gray-700 dark:text-gray-300">Unit Price</th>
                        <th class="text-right py-2 text-sm font-medium text-gray-700 dark:text-gray-300">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <td class="py-3 text-gray-900 dark:text-white">{{ $item->description }}</td>
                            <td class="py-3 text-center text-gray-900 dark:text-white">{{ $item->quantity }}</td>
                            <td class="py-3 text-right text-gray-900 dark:text-white">${{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-3 text-right text-gray-900 dark:text-white">${{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="pt-4 text-right font-semibold text-gray-900 dark:text-white">Total Amount:</td>
                        <td class="pt-4 text-right font-bold text-lg text-gray-900 dark:text-white">
                            ${{ number_format($invoice->total_amount, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Notes -->
        @if($invoice->notes)
            <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Notes</h3>
                <p class="text-gray-600 dark:text-gray-300">{{ $invoice->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
