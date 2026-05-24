<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Perfume extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price', 'stock', 'image', 'brand_id', 'category_id', 'gender', 'is_featured', 'is_active'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'stock' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($perfume) {
            if (empty($perfume->slug)) {
                $perfume->slug = Str::slug($perfume->name);
            }
        });
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/perfumes/default.png');
    }
}
