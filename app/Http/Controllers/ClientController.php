<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::latest()->paginate(10);
        return view('clients.index-modern', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create-modern');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'company' => 'nullable|string|max:255',
        ]);

        Client::create($validated);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client created successfully!');
    }

    public function show(Client $client): View
    {
        $client->load('invoices');
        return view('clients.show-modern', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.edit-modern', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'company' => 'nullable|string|max:255',
        ]);

        $client->update($validated);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client): RedirectResponse
    {
        // Check if client has invoices
        if ($client->invoices()->count() > 0) {
            return redirect()
                ->route('clients.index')
                ->with('error', 'Cannot delete client. This client has ' . $client->invoices()->count() . ' associated invoices. Please delete or reassign the invoices first.');
        }
        
        $client->delete();
        return redirect()
            ->route('clients.index')
            ->with('success', 'Client deleted successfully!');
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->get('type', 'csv');
        
        if ($type === 'csv') {
            return $this->exportCsv();
        } elseif ($type === 'excel') {
            return $this->exportExcel();
        }
        
        abort(404, 'Export type not supported');
    }

    private function exportCsv(): StreamedResponse
    {
        $clients = Client::with('invoices')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($clients) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Client Name',
                'Email',
                'Phone',
                'Company',
                'Address',
                'Total Invoices',
                'Total Revenue',
                'Created At'
            ]);

            // CSV Data
            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->name,
                    $client->email,
                    $client->phone,
                    $client->company,
                    $client->address,
                    $client->invoices->count(),
                    $client->invoices->sum('total_amount'),
                    $client->created_at->format('Y-m-d')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel(): StreamedResponse
    {
        $clients = Client::with('invoices')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($clients) {
            $file = fopen('php://output', 'w');
            
            // Excel-style CSV with BOM for proper UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // CSV Header
            fputcsv($file, [
                'Client Name',
                'Email',
                'Phone',
                'Company',
                'Address',
                'Total Invoices',
                'Total Revenue (IDR)',
                'Created At'
            ]);

            // CSV Data
            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->name,
                    $client->email,
                    $client->phone,
                    $client->company,
                    $client->address,
                    $client->invoices->count(),
                    'Rp ' . number_format((float) $client->invoices->sum('total_amount'), 0, ',', '.'),
                    $client->created_at->format('Y-m-d')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
