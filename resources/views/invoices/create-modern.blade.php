@extends('layouts.app-modern')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Create New Invoice</h1>
            <p class="text-gray-600 mt-1">Generate a professional invoice for your client</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('invoices.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Invoices
            </a>
        </div>
    </div>

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf
        
        <!-- Invoice Details Card -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-6">
            <!-- Card Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-invoice text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Invoice Details</h2>
                        <p class="text-sm text-gray-600">Basic information about this invoice</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Client <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <select 
                                id="client_id" 
                                name="client_id" 
                                class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                required
                            >
                                <option value="">Select a client</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : (request('client_id') == $client->id ? 'selected' : '') }}>
                                        {{ $client->name }}
                                        @if($client->company) - {{ $client->company }} @endif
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
                                value="{{ old('issue_date', today()->format('Y-m-d')) }}" 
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
                                value="{{ old('due_date', today()->addDays(30)->format('Y-m-d')) }}" 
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

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Notes
                        </label>
                        <div class="relative">
                            <div class="absolute top-3 left-3 flex items-start pointer-events-none">
                                <i class="fas fa-sticky-note text-gray-400 mt-0.5"></i>
                            </div>
                            <textarea 
                                id="notes" 
                                name="notes" 
                                rows="3" 
                                class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none" 
                                placeholder="Additional notes or payment instructions..."
                            >{{ old('notes') }}</textarea>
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
        </div>

        <!-- Invoice Items Card -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-6">
            <!-- Card Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-list-ul text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Invoice Items</h2>
                            <p class="text-sm text-gray-600">Add products or services to this invoice</p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        All fields are required
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div id="items-container" class="space-y-4">
                    <div class="item-row bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Description <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="items[0][description]" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                    placeholder="e.g., Web Design Services"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Quantity <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    name="items[0][quantity]" 
                                    min="1" 
                                    value="1" 
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Unit Price <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">Rp</span>
                                    </div>
                                    <input 
                                        type="number" 
                                        name="items[0][unit_price]" 
                                        min="0" 
                                        step="0.01" 
                                        class="pl-8 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                        placeholder="0.00"
                                        required
                                    >
                                </div>
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removeItem(this)" class="w-full px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors flex items-center justify-center">
                                    <i class="fas fa-trash mr-2"></i>
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" onclick="addItem()" class="mt-4 inline-flex items-center px-4 py-2 border border-green-300 text-green-600 rounded-lg hover:bg-green-50 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add Item
                </button>

                <!-- Total Section -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-calculator mr-1"></i>
                            Total calculated automatically
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500">Total Amount</div>
                            <div class="text-2xl font-bold text-gray-900">
                                Rp <span id="total-amount">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center bg-white rounded-xl border border-gray-200 p-6">
            <div class="mb-4 sm:mb-0">
                <p class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Review all information before creating the invoice
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('invoices.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-save mr-2"></i>
                    Create Invoice
                </button>
            </div>
        </div>
    </form>
</div>

<script>
let itemCount = 1;

function addItem() {
    const container = document.getElementById('items-container');
    const itemRow = document.createElement('div');
    itemRow.className = 'item-row bg-gray-50 p-4 rounded-lg border border-gray-200';
    itemRow.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="items[${itemCount}][description]" 
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                    placeholder="e.g., Web Design Services"
                    required
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Quantity <span class="text-red-500">*</span>
                </label>
                <input 
                    type="number" 
                    name="items[${itemCount}][quantity]" 
                    min="1" 
                    value="1" 
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                    required
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Unit Price <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500">Rp</span>
                    </div>
                    <input 
                        type="number" 
                        name="items[${itemCount}][unit_price]" 
                        min="0" 
                        step="0.01" 
                        class="pl-8 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                        placeholder="0.00"
                        required
                    >
                </div>
            </div>
            <div class="flex items-end">
                <button type="button" onclick="removeItem(this)" class="w-full px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors flex items-center justify-center">
                    <i class="fas fa-trash mr-2"></i>
                    Remove
                </button>
            </div>
        </div>
    `;
    container.appendChild(itemRow);
    itemCount++;
}

function removeItem(button) {
    const itemRows = document.querySelectorAll('.item-row');
    if (itemRows.length > 1) {
        button.closest('.item-row').remove();
        calculateTotal();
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
    // Auto-select client if client_id is in URL
    const urlParams = new URLSearchParams(window.location.search);
    const clientId = urlParams.get('client_id');
    if (clientId) {
        document.getElementById('client_id').value = clientId;
    }
    
    // Calculate total on input change
    document.addEventListener('input', function(e) {
        if (e.target.name && (e.target.name.includes('quantity') || e.target.name.includes('unit_price'))) {
            calculateTotal();
        }
    });
});
</script>
@endsection
