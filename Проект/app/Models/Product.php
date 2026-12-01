<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'manufacturer',
        'image',
        'composition',
        'description',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function stockItems()
    {
        return $this->hasMany(StockItem::class);
    }

    public function totalStock(): int
    {
        return (int) $this->stockItems->sum('quantity');
    }

    public function isLowStock(): bool
    {
        return $this->totalStock() <= 3;
    }

    public function availableStockItems()
    {
        return $this->stockItems
            ->where('quantity', '>', 0)
            ->sortBy(fn (StockItem $item) => (float) $item->size->value)
            ->values();
    }
}
