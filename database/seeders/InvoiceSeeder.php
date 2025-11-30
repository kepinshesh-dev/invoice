<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing invoices and items to avoid duplicates
        DB::table('invoice_items')->delete();
        DB::table('invoices')->delete();
        
        // Get clients to link invoices
        $clients = Client::all();
        
        if ($clients->isEmpty()) {
            $this->command->error('No clients found. Please run ClientSeeder first!');
            return;
        }
        
        $invoices = [
            // Invoice 1 - PT. Mega Karya Mandiri (Paid)
            [
                'client_id' => $clients->where('company', 'PT. Mega Karya Mandiri')->first()->id,
                'invoice_number' => 'INV-2024-001',
                'issue_date' => '2024-01-15',
                'due_date' => '2024-02-15',
                'status' => 'paid',
                'notes' => 'Pembayaran untuk jasa konsultasi teknologi bulan Januari 2024',
                'created_at' => '2024-01-15 10:00:00',
                'updated_at' => '2024-02-10 14:30:00',
                'items' => [
                    ['description' => 'Jasa Konsultasi IT Infrastructure', 'quantity' => 1, 'unit_price' => 15000000],
                    ['description' => 'Maintenance Server Monthly', 'quantity' => 1, 'unit_price' => 8500000],
                    ['description' => 'Cloud Storage (500GB)', 'quantity' => 1, 'unit_price' => 2500000],
                ]
            ],
            
            // Invoice 2 - PT. Citra Teknologi Indonesia (Sent - Unpaid)
            [
                'client_id' => $clients->where('company', 'PT. Citra Teknologi Indonesia')->first()->id,
                'invoice_number' => 'INV-2024-002',
                'issue_date' => '2024-02-20',
                'due_date' => '2024-03-20',
                'status' => 'sent',
                'notes' => 'Pembelian software lisensi dan implementasi sistem',
                'created_at' => '2024-02-20 09:15:00',
                'updated_at' => '2024-02-20 09:15:00',
                'items' => [
                    ['description' => 'ERP System License (1 tahun)', 'quantity' => 1, 'unit_price' => 45000000],
                    ['description' => 'Implementation Service', 'quantity' => 1, 'unit_price' => 25000000],
                    ['description' => 'Training Session (10 orang)', 'quantity' => 10, 'unit_price' => 1500000],
                ]
            ],
            
            // Invoice 3 - CV. Anugrah Jaya Abadi (Paid)
            [
                'client_id' => $clients->where('company', 'CV. Anugrah Jaya Abadi')->first()->id,
                'invoice_number' => 'INV-2024-003',
                'issue_date' => '2024-03-10',
                'due_date' => '2024-04-10',
                'status' => 'paid',
                'notes' => 'Website development dan hosting',
                'created_at' => '2024-03-10 11:30:00',
                'updated_at' => '2024-04-05 16:45:00',
                'items' => [
                    ['description' => 'Website Company Profile', 'quantity' => 1, 'unit_price' => 12000000],
                    ['description' => 'Domain Registration (.com)', 'quantity' => 1, 'unit_price' => 500000],
                    ['description' => 'Hosting Annual (Unlimited)', 'quantity' => 1, 'unit_price' => 3000000],
                ]
            ],
            
            // Invoice 4 - PT. Digital Solusi Nusantara (Sent)
            [
                'client_id' => $clients->where('company', 'PT. Digital Solusi Nusantara')->first()->id,
                'invoice_number' => 'INV-2024-004',
                'issue_date' => '2024-04-05',
                'due_date' => '2024-05-05',
                'status' => 'sent',
                'notes' => 'Digital marketing campaign dan social media management',
                'created_at' => '2024-04-05 13:20:00',
                'updated_at' => '2024-04-20 10:15:00',
                'items' => [
                    ['description' => 'Social Media Management (3 bulan)', 'quantity' => 3, 'unit_price' => 8000000],
                    ['description' => 'Google Ads Campaign Setup', 'quantity' => 1, 'unit_price' => 15000000],
                    ['description' => 'Content Creation (20 artikel)', 'quantity' => 20, 'unit_price' => 750000],
                ]
            ],
            
            // Invoice 5 - PT. Prima Cipta Semesta (Paid)
            [
                'client_id' => $clients->where('company', 'PT. Prima Cipta Semesta')->first()->id,
                'invoice_number' => 'INV-2024-005',
                'issue_date' => '2024-05-18',
                'due_date' => '2024-06-18',
                'status' => 'paid',
                'notes' => 'Network infrastructure upgrade dan security system',
                'created_at' => '2024-05-18 14:00:00',
                'updated_at' => '2024-06-15 11:30:00',
                'items' => [
                    ['description' => 'Network Switch Cisco 2960X', 'quantity' => 4, 'unit_price' => 5500000],
                    ['description' => 'Firewall Installation', 'quantity' => 1, 'unit_price' => 18000000],
                    ['description' => 'Cabling & Installation', 'quantity' => 1, 'unit_price' => 7500000],
                ]
            ],
            
            // Invoice 6 - CV. Karya Mitra Sejati (Sent - Overdue)
            [
                'client_id' => $clients->where('company', 'CV. Karya Mitra Sejati')->first()->id,
                'invoice_number' => 'INV-2024-006',
                'issue_date' => '2024-06-25',
                'due_date' => '2024-07-25',
                'status' => 'overdue',
                'notes' => 'Aplikasi inventory management system',
                'created_at' => '2024-06-25 10:45:00',
                'updated_at' => '2024-06-25 10:45:00',
                'items' => [
                    ['description' => 'Custom Inventory System', 'quantity' => 1, 'unit_price' => 35000000],
                    ['description' => 'Mobile App Development', 'quantity' => 1, 'unit_price' => 20000000],
                    ['description' => 'Data Migration Service', 'quantity' => 1, 'unit_price' => 8000000],
                ]
            ],
            
            // Invoice 7 - PT. Inti Persada Teknologi (Paid)
            [
                'client_id' => $clients->where('company', 'PT. Inti Persada Teknologi')->first()->id,
                'invoice_number' => 'INV-2024-007',
                'issue_date' => '2024-07-30',
                'due_date' => '2024-08-30',
                'status' => 'paid',
                'notes' => 'Cloud migration dan backup solution',
                'created_at' => '2024-07-30 15:30:00',
                'updated_at' => '2024-08-25 09:20:00',
                'items' => [
                    ['description' => 'Cloud Migration Service', 'quantity' => 1, 'unit_price' => 28000000],
                    ['description' => 'Backup Solution Setup', 'quantity' => 1, 'unit_price' => 12000000],
                    ['description' => 'Monthly Support (3 bulan)', 'quantity' => 3, 'unit_price' => 4500000],
                ]
            ],
            
            // Invoice 8 - PT. Berkah Makmur Sejahtera (Sent)
            [
                'client_id' => $clients->where('company', 'PT. Berkah Makmur Sejahtera')->first()->id,
                'invoice_number' => 'INV-2024-008',
                'issue_date' => '2024-08-12',
                'due_date' => '2024-09-12',
                'status' => 'sent',
                'notes' => 'IT support dan maintenance contract',
                'created_at' => '2024-08-12 08:00:00',
                'updated_at' => '2024-08-28 14:15:00',
                'items' => [
                    ['description' => 'Annual IT Support Contract', 'quantity' => 1, 'unit_price' => 48000000],
                    ['description' => 'Hardware Replacement', 'quantity' => 2, 'unit_price' => 6500000],
                    ['description' => 'Emergency Support (24/7)', 'quantity' => 1, 'unit_price' => 15000000],
                ]
            ],
            
            // Invoice 9 - PT. Mega Karya Mandiri (Paid) - Repeat Client
            [
                'client_id' => $clients->where('company', 'PT. Mega Karya Mandiri')->first()->id,
                'invoice_number' => 'INV-2024-009',
                'issue_date' => '2024-09-20',
                'due_date' => '2024-10-20',
                'status' => 'paid',
                'notes' => 'Upgrade sistem dan training karyawan',
                'created_at' => '2024-09-20 11:00:00',
                'updated_at' => '2024-10-15 16:30:00',
                'items' => [
                    ['description' => 'System Upgrade Package', 'quantity' => 1, 'unit_price' => 22000000],
                    ['description' => 'Employee Training (15 orang)', 'quantity' => 15, 'unit_price' => 1200000],
                    ['description' => 'Documentation & Manual', 'quantity' => 1, 'unit_price' => 3500000],
                ]
            ],
            
            // Invoice 10 - PT. Citra Teknologi Indonesia (Sent) - Repeat Client
            [
                'client_id' => $clients->where('company', 'PT. Citra Teknologi Indonesia')->first()->id,
                'invoice_number' => 'INV-2024-010',
                'issue_date' => '2024-10-28',
                'due_date' => '2024-11-28',
                'status' => 'sent',
                'notes' => 'Additional module dan customization',
                'created_at' => '2024-10-28 09:30:00',
                'updated_at' => '2024-10-28 09:30:00',
                'items' => [
                    ['description' => 'Custom Module Development', 'quantity' => 1, 'unit_price' => 18000000],
                    ['description' => 'API Integration Service', 'quantity' => 1, 'unit_price' => 12000000],
                    ['description' => 'Testing & QA', 'quantity' => 1, 'unit_price' => 6000000],
                ]
            ],
            
            // Invoice 11 - CV. Anugrah Jaya Abadi (Paid) - Repeat Client
            [
                'client_id' => $clients->where('company', 'CV. Anugrah Jaya Abadi')->first()->id,
                'invoice_number' => 'INV-2024-011',
                'issue_date' => '2024-11-05',
                'due_date' => '2024-12-05',
                'status' => 'paid',
                'notes' => 'SEO optimization dan content marketing',
                'created_at' => '2024-11-05 13:45:00',
                'updated_at' => '2024-11-28 10:20:00',
                'items' => [
                    ['description' => 'SEO Optimization Package', 'quantity' => 1, 'unit_price' => 15000000],
                    ['description' => 'Content Marketing (3 bulan)', 'quantity' => 3, 'unit_price' => 5500000],
                    ['description' => 'Monthly Report & Analysis', 'quantity' => 3, 'unit_price' => 2000000],
                ]
            ],
            
            // Invoice 12 - PT. Digital Solusi Nusantara (Paid) - Repeat Client
            [
                'client_id' => $clients->where('company', 'PT. Digital Solusi Nusantara')->first()->id,
                'invoice_number' => 'INV-2024-012',
                'issue_date' => '2024-11-15',
                'due_date' => '2024-12-15',
                'status' => 'paid',
                'notes' => 'E-commerce platform development',
                'created_at' => '2024-11-15 10:15:00',
                'updated_at' => '2024-12-01 14:45:00',
                'items' => [
                    ['description' => 'E-commerce Platform', 'quantity' => 1, 'unit_price' => 45000000],
                    ['description' => 'Payment Gateway Integration', 'quantity' => 1, 'unit_price' => 8000000],
                    ['description' => 'Mobile App (iOS & Android)', 'quantity' => 2, 'unit_price' => 15000000],
                ]
            ],
        ];
        
        foreach ($invoices as $invoiceData) {
            // Extract items from invoice data
            $items = $invoiceData['items'];
            unset($invoiceData['items']);
            
            // Calculate total amount
            $totalAmount = 0;
            foreach ($items as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }
            
            // Add total amount to invoice data
            $invoiceData['total_amount'] = $totalAmount;
            
            // Create invoice
            $invoice = Invoice::create($invoiceData);
            
            // Create invoice items
            foreach ($items as $itemData) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $itemData['description'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total' => $itemData['quantity'] * $itemData['unit_price'],
                    'created_at' => $invoice->created_at,
                    'updated_at' => $invoice->updated_at,
                ]);
            }
        }
        
        $this->command->info('Real invoices data seeded successfully!');
        $this->command->info('Total invoices created: ' . count($invoices));
    }
}
