<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'number',
        'ordered_at',
        'user_id',
        'last_name',
        'first_name',
        'middle_name',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'ordered_at' => 'date',
            'total' => 'float',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customerName(): string
    {
        return trim($this->last_name.' '.$this->first_name.' '.$this->middle_name);
    }

    public function recalculateTotal(): void
    {
        $this->total = $this->items()->sum('line_total');
        $this->save();
    }
}
