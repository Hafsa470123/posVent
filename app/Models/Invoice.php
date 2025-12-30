<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modèle Invoice
class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'employee_id',
        'customer_name',
        'employee_name',
        'subtotal',
        'discount',
        'amount_ex_vat',
        'vat_type',
        'vat_rate',
        'vat_amount',
        'total_amount',
        'payment_method',
        'payment_received',
        'balance_due',
        'change_due',
        'status'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'amount_ex_vat' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_received' => 'decimal:2',
        'balance_due' => 'decimal:2',
        'change_due' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (!$invoice->invoice_number) {
                $invoice->invoice_number = 'INV-' . date('Y') . '-' . str_pad(static::max('id') + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    // Relations
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Méthodes de calcul
    public function calculateTotals()
    {
        $this->subtotal = $this->items->sum('total');
        $this->amount_ex_vat = $this->subtotal - $this->discount;
        $this->vat_amount = $this->amount_ex_vat * ($this->vat_rate / 100);
        $this->total_amount = $this->amount_ex_vat + $this->vat_amount;
        $this->balance_due = max(0, $this->total_amount - $this->payment_received);
        $this->change_due = max(0, $this->payment_received - $this->total_amount);
        $this->save();
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOnHold($query)
    {
        return $query->where('status', 'hold');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}