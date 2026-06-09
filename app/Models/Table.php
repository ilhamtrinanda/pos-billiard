<?php
// app/Models/Table.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Table extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchant_id',
        'name',
        'price_per_hour',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function activeTransaction()
    {
        return $this->hasOne(Transaction::class)->where('status', 'active')->latest();
    }

    public function isOccupied(): bool
    {
        return $this->status === 'occupied';
    }
}
