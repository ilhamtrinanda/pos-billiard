<?php
// app/Models/Transaction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchant_id',
        'table_id',
        'user_id',
        'invoice_number',
        'started_at',
        'ended_at',
        'duration_minutes',
        'table_fee',
        'product_total',
        'grand_total',
        'payment_method',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'started_at'    => 'datetime',
        'ended_at'      => 'datetime',
        'paid_at'       => 'datetime',
        'table_fee'     => 'decimal:2',
        'product_total' => 'decimal:2',
        'grand_total'   => 'decimal:2',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
    public function table()
    {
        return $this->belongsTo(Table::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    // Generate invoice unik per merchant
    public static function generateInvoice(int $merchantId): string
    {
        $prefix = 'INV-' . $merchantId . '-' . now()->format('Ymd');
        $last   = static::where('invoice_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    // Hitung biaya meja berdasarkan durasi & harga/jam
    public static function calcTableFee(float $pricePerHour, int $minutes): float
    {
        return round(($pricePerHour / 60) * $minutes, 2);
    }

    public function recalcTotal(): void
    {
        $productTotal       = $this->items()->sum('subtotal');
        $this->product_total = $productTotal;
        $this->grand_total   = $this->table_fee + $productTotal;
        $this->save();
    }
}
