<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index(): View
    {
        return view('settings.index');
    }

    /**
     * Update general settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'currency' => 'required|string|in:IDR,USD,EUR',
            'date_format' => 'required|string|in:M d, Y,d/m/Y,Y-m-d',
            'email_notifications.invoice_created' => 'boolean',
            'email_notifications.invoice_paid' => 'boolean',
            'email_notifications.invoice_overdue' => 'boolean',
        ]);

        // Update .env file or config
        // For now, we'll just flash a success message
        // In a real application, you'd update configuration files or database

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully!');
    }

    /**
     * Update invoice settings.
     */
    public function updateInvoiceSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_prefix' => 'required|string|max:10',
            'next_invoice_number' => 'required|integer|min:1',
            'default_due_days' => 'required|integer|min:1|max:365',
            'tax_rate' => 'required|numeric|min:0|max:100',
        ]);

        // Update invoice settings
        // In a real application, you'd save these to database or config

        return redirect()->route('settings.index')->with('success', 'Invoice settings updated successfully!');
    }
}
