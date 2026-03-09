<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductLoss extends Model
{
    protected $table = 'product_losses';

    protected $fillable = [
        'outlet_id', 
        'product_id', 
        'quantity', 
        'loss_value', 
        'reason', 
        'status', 
        'image'
    ];


    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
