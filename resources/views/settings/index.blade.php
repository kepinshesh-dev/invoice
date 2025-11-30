@extends('layouts.app-modern')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Settings</h1>
            <p class="text-gray-600 mt-1">Configure your application preferences and system settings</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Dashboard
            </a>
        </div>
    </div>

    <!-- General Settings Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-cog text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">General Settings</h2>
                    <p class="text-sm text-gray-600">Basic application configuration</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Application Name -->
                <div>
                    <label for="app_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Application Name
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-building text-gray-400"></i>
                        </div>
                        <input 
                            type="text" 
                            id="app_name" 
                            name="app_name" 
                            value="{{ config('app.name', 'Kevin Invoice') }}" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                        >
                    </div>
                    <p class="mt-1 text-sm text-gray-500">This name will be displayed throughout the application</p>
                </div>

                <!-- Default Currency -->
                <div>
                    <label for="currency" class="block text-sm font-medium text-gray-700 mb-2">
                        Default Currency
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-coins text-gray-400"></i>
                        </div>
                        <select 
                            id="currency" 
                            name="currency" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                        >
                            <option value="IDR" {{ config('app.currency', 'IDR') === 'IDR' ? 'selected' : '' }}>Indonesian Rupiah (IDR)</option>
                            <option value="USD" {{ config('app.currency', 'IDR') === 'USD' ? 'selected' : '' }}>US Dollar (USD)</option>
                            <option value="EUR" {{ config('app.currency', 'IDR') === 'EUR' ? 'selected' : '' }}>Euro (EUR)</option>
                        </select>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Default currency for invoices and reports</p>
                </div>

                <!-- Date Format -->
                <div>
                    <label for="date_format" class="block text-sm font-medium text-gray-700 mb-2">
                        Date Format
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                        <select 
                            id="date_format" 
                            name="date_format" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                        >
                            <option value="M d, Y" {{ config('app.date_format', 'M d, Y') === 'M d, Y' ? 'selected' : '' }}>Jan 01, 2024</option>
                            <option value="d/m/Y" {{ config('app.date_format', 'M d, Y') === 'd/m/Y' ? 'selected' : '' }}>01/01/2024</option>
                            <option value="Y-m-d" {{ config('app.date_format', 'M d, Y') === 'Y-m-d' ? 'selected' : '' }}>2024-01-01</option>
                        </select>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Default date format for display</p>
                </div>

                <!-- Email Notifications -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email Notifications
                    </label>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="email_notifications[invoice_created]" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500" {{ config('settings.email_notifications.invoice_created', true) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-gray-700">Invoice created</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="email_notifications[invoice_paid]" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500" {{ config('settings.email_notifications.invoice_paid', true) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-gray-700">Invoice paid</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="email_notifications[invoice_overdue]" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500" {{ config('settings.email_notifications.invoice_overdue', true) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-gray-700">Invoice overdue</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-purple-600 to-purple-700 text-white font-medium rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Invoice Settings Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-cyan-50">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-invoice text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Invoice Settings</h2>
                    <p class="text-sm text-gray-600">Configure invoice defaults and numbering</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <form method="POST" action="{{ route('settings.invoice.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Invoice Prefix -->
                <div>
                    <label for="invoice_prefix" class="block text-sm font-medium text-gray-700 mb-2">
                        Invoice Number Prefix
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400"></i>
                        </div>
                        <input 
                            type="text" 
                            id="invoice_prefix" 
                            name="invoice_prefix" 
                            value="{{ config('settings.invoice.prefix', 'INV') }}" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            placeholder="INV"
                        >
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Prefix for invoice numbers (e.g., INV, INV-)</p>
                </div>

                <!-- Next Invoice Number -->
                <div>
                    <label for="next_invoice_number" class="block text-sm font-medium text-gray-700 mb-2">
                        Next Invoice Number
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sort-numeric-up text-gray-400"></i>
                        </div>
                        <input 
                            type="number" 
                            id="next_invoice_number" 
                            name="next_invoice_number" 
                            value="{{ config('settings.invoice.next_number', 1) }}" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            min="1"
                        >
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Starting number for new invoices</p>
                </div>

                <!-- Default Due Days -->
                <div>
                    <label for="default_due_days" class="block text-sm font-medium text-gray-700 mb-2">
                        Default Due Days
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-clock text-gray-400"></i>
                        </div>
                        <input 
                            type="number" 
                            id="default_due_days" 
                            name="default_due_days" 
                            value="{{ config('settings.invoice.default_due_days', 30) }}" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            min="1"
                            max="365"
                        >
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Default number of days until invoice is due</p>
                </div>

                <!-- Tax Rate -->
                <div>
                    <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-2">
                        Default Tax Rate (%)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-percentage text-gray-400"></i>
                        </div>
                        <input 
                            type="number" 
                            id="tax_rate" 
                            name="tax_rate" 
                            value="{{ config('settings.invoice.tax_rate', 0) }}" 
                            class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            min="0"
                            max="100"
                            step="0.1"
                        >
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Default tax rate for new invoices (0 for no tax)</p>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>
                        Save Invoice Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- System Information Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-slate-50">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gray-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">System Information</h2>
                    <p class="text-sm text-gray-600">Application version and environment details</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Application Details</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Version</dt>
                            <dd class="text-sm font-medium text-gray-900">v1.0.0</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Environment</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ config('app.env') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Debug Mode</dt>
                            <dd class="text-sm font-medium text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ config('app.debug') ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-2">System Resources</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">PHP Version</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ PHP_VERSION }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Laravel Version</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ app()->version() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Database</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ config('database.default') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Last Backup</h3>
                        <p class="text-sm text-gray-500">No backup scheduled</p>
                    </div>
                    <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Export Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
