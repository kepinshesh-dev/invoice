<?php

// app/Http/Controllers/InvoiceController.php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Dompdf\Dompdf;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::with('client')
            ->latest()
            ->paginate(10);
            
        $clients = Client::all();
        return view('invoices.index-modern', compact('invoices', 'clients'));
    }

    public function create(): View
    {
        $clients = Client::all();
        return view('invoices.create-modern', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create([
            'client_id' => $validated['client_id'],
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'total_amount' => 0, // Will be calculated below
            'status' => 'draft',
            'notes' => $validated['notes'] ?? null,
        ]);

        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $total = $item['quantity'] * $item['unit_price'];
            $totalAmount += $total;
            
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $total,
            ]);
        }

        $invoice->update(['total_amount' => $totalAmount]);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice created successfully!');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['client', 'items']);
        return view('invoices.show-modern', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $clients = Client::all();
        $invoice->load('items');
        return view('invoices.edit-modern', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'status' => 'required|in:draft,sent,paid,overdue',
            'notes' => 'nullable|string',
        ]);

        $invoice->update($validated);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully!');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();
        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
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
        $invoices = Invoice::with('client')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="invoices_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Invoice Number',
                'Client Name',
                'Client Email',
                'Issue Date',
                'Due Date',
                'Status',
                'Total Amount',
                'Notes'
            ]);

            // CSV Data
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->client->name,
                    $invoice->client->email,
                    $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d') : '',
                    $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '',
                    ucfirst($invoice->status),
                    $invoice->total_amount,
                    $invoice->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel(): StreamedResponse
    {
        $invoices = Invoice::with('client')
            ->latest()
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="invoices_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');
            
            // Excel-style CSV with BOM for proper UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // CSV Header
            fputcsv($file, [
                'Invoice Number',
                'Client Name',
                'Client Email',
                'Issue Date',
                'Due Date',
                'Status',
                'Total Amount (IDR)',
                'Notes'
            ]);

            // CSV Data
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->client->name,
                    $invoice->client->email,
                    $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d') : '',
                    $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '',
                    ucfirst($invoice->status),
                    'Rp ' . number_format((float) $invoice->total_amount, 0, ',', '.'),
                    $invoice->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function downloadPdf(Invoice $invoice)
    {
        // Load the invoice with relationships
        $invoice->load(['client', 'items']);
        
        // Generate PDF content (simple HTML to PDF conversion)
        $html = view('invoices.pdf', compact('invoice'))->render();
        
        // Use DomPDF for PDF generation
        $pdf = new Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();
        
        return $pdf->stream('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
