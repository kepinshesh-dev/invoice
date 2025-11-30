<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'invoice_number',
        'issue_date',
        'due_date',
        'total_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public static function generateInvoiceNumber(): string
    {
        $latest = self::latest()->first();
        if ($latest && preg_match('/INV-(\d{4})-(\d{3})$/', $latest->invoice_number, $matches)) {
            $year = $matches[1];
            $number = intval($matches[2]) + 1;
            $currentYear = date('Y');
            if ($year != $currentYear) {
                $number = 1; // Reset number if year changed
                $year = $currentYear;
            }
        } else {
            $year = date('Y');
            $number = 1;
        }
        return 'INV-' . $year . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
