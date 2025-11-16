<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;
    protected $table = 'transaction';

    protected $fillable = [
        'product_id',
        'total',
        'purchase_quantity',
        'payment',
        'change',
        'transaction_date'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product');
    }
}
