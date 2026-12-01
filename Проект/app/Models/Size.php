<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = ['value'];

    protected function casts(): array
    {
        return [
            'value' => 'float',
        ];
    }

    public function stockItems()
    {
        return $this->hasMany(StockItem::class);
    }

    public function label(): string
    {
        $value = rtrim(rtrim(number_format($this->value, 1, '.', ''), '0'), '.');

        return $value;
    }
}
