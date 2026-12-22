<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_number',
        'customer_name',
        'customer_phone',
        'subtotal',
        'discount',
        'grand_total',
        'notes',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }
}
