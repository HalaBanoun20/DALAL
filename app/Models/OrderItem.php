<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'perfume_id', 'quantity', 'price'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'quantity' => 'integer'];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function perfume()
    {
        return $this->belongsTo(Perfume::class);
    }
}
