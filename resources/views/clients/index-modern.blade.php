@extends('layouts.app-modern')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Clients</h1>
            <p class="text-gray-600 mt-1">Manage your client relationships and track their invoice history</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <!-- Export Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i class="fas fa-download mr-2"></i>
                    Export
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
                        <a href="{{ route('clients.export', ['type' => 'csv']) }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-csv mr-2 text-green-600"></i>
                            Export as CSV
                        </a>
                        <a href="{{ route('clients.export', ['type' => 'excel']) }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-file-excel mr-2 text-green-600"></i>
                            Export as Excel
                        </a>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('clients.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:scale-105 shadow-lg">
                <i class="fas fa-user-plus mr-2"></i>
                Add Client
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Search and Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <div class="relative">
                    <input type="text" placeholder="Search clients by name, email, or company..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <div>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>All Clients</option>
                    <option>Active Clients</option>
                    <option>Inactive Clients</option>
                    <option>New Clients (30 days)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Client Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Clients</p>
                    <p class="text-2xl font-bold">{{ $clients->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-4 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Active This Month</p>
                    <p class="text-2xl font-bold">{{ \App\Models\Client::whereHas('invoices', function($q) { $q->whereMonth('created_at', now()->month); })->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-4 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">New This Month</p>
                    <p class="text-2xl font-bold">{{ \App\Models\Client::whereMonth('created_at', now()->month)->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl p-4 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold">Rp {{ number_format(\App\Models\Client::withSum('invoices', 'total_amount')->get()->sum('invoices_sum_total_amount'), 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-coins text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Clients Grid -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">All Clients</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">{{ $clients->count() }} clients</span>
                    <div class="flex items-center space-x-1">
                        <button class="p-2 text-blue-600 hover:text-blue-700 transition-colors">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($clients as $client)
                    <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-200 hover:border-blue-300">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white text-lg font-bold">{{ substr($client->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">{{ $client->name }}</h4>
                                    @if($client->company)
                                        <p class="text-sm text-gray-600">{{ $client->company }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="relative">
                                <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors" onclick="toggleDropdown('client-dropdown-{{ $client->id }}')">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div id="client-dropdown-{{ $client->id }}" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                                    <div class="py-1">
                                        <a href="{{ route('clients.show', $client) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-eye mr-2"></i> View Details
                                        </a>
                                        <a href="{{ route('clients.edit', $client) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-edit mr-2"></i> Edit
                                        </a>
                                        <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            <i class="fas fa-file-invoice mr-2"></i> Create Invoice
                                        </a>
                                        <div class="border-t border-gray-100"></div>
                                        <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this client? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                                <i class="fas fa-trash mr-2"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                {{ $client->email }}
                            </div>
                            
                            @if($client->phone)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-phone mr-2 text-gray-400"></i>
                                    {{ $client->phone }}
                                </div>
                            @endif
                            
                            @if($client->address)
                                <div class="flex items-start text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2 text-gray-400 mt-0.5"></i>
                                    <span>{{ $client->address }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600">Total Invoices</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $client->invoices->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-600">Total Revenue</span>
                                <span class="text-sm font-semibold text-green-600">Rp {{ number_format($client->invoices->sum('total_amount'), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Last Invoice</span>
                                <span class="text-sm text-gray-900">
                                    @if($client->invoices->last())
                                        {{ $client->invoices->last() ? \Carbon\Carbon::parse($client->invoices->last()->created_at)->format('M d, Y') : 'N/A' }}
                                    @else
                                        <span class="text-gray-400">No invoices</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex space-x-2">
                            <a href="{{ route('clients.show', $client) }}" class="flex-1 text-center px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors text-sm font-medium">
                                View Details
                            </a>
                            <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="flex-1 text-center px-3 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors text-sm font-medium">
                                New Invoice
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-500">
                            <i class="fas fa-users text-4xl mb-4"></i>
                            <p class="text-lg font-medium">No clients found</p>
                            <p class="text-sm mt-2">Add your first client to get started</p>
                            <a href="{{ route('clients.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 mt-4">
                                <i class="fas fa-user-plus mr-2"></i>
                                Add Client
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- Pagination -->
        @if ($clients->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('hidden');
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function closeDropdown(e) {
        if (!dropdown.contains(e.target) && !e.target.closest('button')) {
            dropdown.classList.add('hidden');
            document.removeEventListener('click', closeDropdown);
        }
    });
}
</script>
@endsection
