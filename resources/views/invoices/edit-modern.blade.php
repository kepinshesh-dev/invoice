@extends('layouts.app-modern')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Invoice</h1>
            <p class="text-gray-600 mt-1">Update invoice details and line items</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('invoices.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Invoices
            </a>
        </div>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-invoice-edit text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Invoice Details</h2>
                    <p class="text-sm text-gray-600">Edit invoice information and line items</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('invoices.update', $invoice) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Invoice Information Section -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                        Invoice Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Invoice Number -->
                        <div>
                            <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-2">
                                Invoice Number
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-hashtag text-gray-400"></i>
                                </div>
                                <input 
                                    type="text" 
                                    id="invoice_number" 
                                    name="invoice_number" 
                                    value="{{ old('invoice_number', $invoice->invoice_number) }}" 
                                    class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500" 
                                    readonly
                                >
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Auto-generated, cannot be changed</p>
                        </div>

                        <!-- Client Selection -->
                        <div>
                            <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Client <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user-tie text-gray-400"></i>
                                </div>
                                <select 
                                    id="client_id" 
                                    name="client_id" 
                                    class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                    required
                                >
                                    <option value="">Select a client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                            @if($client->company)
                                                - {{ $client->company }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('client_id')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Issue Date -->
                        <div>
                            <label for="issue_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Issue Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar text-gray-400"></i>
                                </div>
                                <input 
                                    type="date" 
                                    id="issue_date" 
                                    name="issue_date" 
                                    value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}" 
                                    class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                    required
                                >
                            </div>
                            @error('issue_date')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Due Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-clock text-gray-400"></i>
                                </div>
                                <input 
                                    type="date" 
                                    id="due_date" 
                                    name="due_date" 
                                    value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" 
                                    class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                    required
                                >
                            </div>
                            @error('due_date')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tag text-gray-400"></i>
                                </div>
                                <select 
                                    id="status" 
                                    name="status" 
                                    class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                    required
                                >
                                    <option value="draft" {{ old('status', $invoice->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="sent" {{ old('status', $invoice->status) === 'sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="paid" {{ old('status', $invoice->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="overdue" {{ old('status', $invoice->status) === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                </select>
                            </div>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Notes
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                                    <i class="fas fa-sticky-note text-gray-400"></i>
                                </div>
                                <textarea 
                                    id="notes" 
                                    name="notes" 
                                    rows="1" 
                                    class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                    placeholder="Additional notes..."
                                >{{ old('notes', $invoice->notes) }}</textarea>
                            </div>
                            @error('notes')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Line Items Section -->
                <div class="space-y-4 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900 flex items-center">
                            <i class="fas fa-list-alt mr-2 text-blue-600"></i>
                            Line Items
                        </h3>
                        <button type="button" onclick="addItem()" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-plus mr-1"></i>
                            Add Item
                        </button>
                    </div>
                    
                    <div id="items-container" class="space-y-3">
                        @foreach($invoice->items as $index => $item)
                            <div class="item-row bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <input type="text" name="items[{{ $index + 1 }}][description]" value="{{ old('items.' . ($index + 1) . '.description', $item->description) }}" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Item description" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                        <input type="number" name="items[{{ $index + 1 }}][quantity]" value="{{ old('items.' . ($index + 1) . '.quantity', $item->quantity) }}" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="1" min="1" step="0.01" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500">Rp</span>
                                            </div>
                                            <input type="number" name="items[{{ $index + 1 }}][unit_price]" value="{{ old('items.' . ($index + 1) . '.unit_price', $item->unit_price) }}" class="pl-8 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" step="0.01" required>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="removeItem(this)" class="mt-3 text-red-600 hover:text-red-800 text-sm font-medium">
                                    <i class="fas fa-trash mr-1"></i>
                                    Remove
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Total Section -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-calculator mr-1"></i>
                            Total calculated automatically
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Total Amount</div>
                            <div class="text-2xl font-bold text-gray-900">
                                Rp <span id="total-amount">{{ number_format($invoice->items->sum(function($item) { return $item->quantity * $item->unit_price; }), 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row sm:justify-end sm:items-center space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>
                        Update Invoice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let itemCount = parseInt('{{ $invoice->items->count() }}');

function addItem() {
    itemCount++;
    const container = document.getElementById('items-container');
    const newItem = document.createElement('div');
    newItem.className = 'item-row bg-gray-50 rounded-lg p-4 border border-gray-200';
    newItem.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <input type="text" name="items[${itemCount}][description]" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Item description" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <input type="number" name="items[${itemCount}][quantity]" class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="1" min="1" step="0.01" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500">Rp</span>
                    </div>
                    <input type="number" name="items[${itemCount}][unit_price]" class="pl-8 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0" step="0.01" required>
                </div>
            </div>
        </div>
        <button type="button" onclick="removeItem(this)" class="mt-3 text-red-600 hover:text-red-800 text-sm font-medium">
            <i class="fas fa-trash mr-1"></i>
            Remove
        </button>
    `;
    container.appendChild(newItem);
}

function removeItem(button) {
    if (document.querySelectorAll('.item-row').length > 1) {
        button.closest('.item-row').remove();
        calculateTotal();
    } else {
        alert('At least one item is required');
    }
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const quantity = parseFloat(row.querySelector('input[name*="quantity"]').value) || 0;
        const unitPrice = parseFloat(row.querySelector('input[name*="unit_price"]').value) || 0;
        total += quantity * unitPrice;
    });
    // Format sebagai Rupiah Indonesia
    const formattedTotal = new Intl.NumberFormat('id-ID').format(total);
    document.getElementById('total-amount').textContent = formattedTotal;
}

document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to all inputs for auto-calculation
    document.addEventListener('input', function(e) {
        if (e.target.name && (e.target.name.includes('quantity') || e.target.name.includes('unit_price'))) {
            calculateTotal();
        }
    });
});
</script>
@endsection
