<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'session_id', 'total_price'];

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function calculateTotal()
    {
        $this->total_price = $this->items()->sum('subtotal');
        $this->save();
        return $this->total_price;
    }
}
