<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name', 'code', 'category_id', 'stock',
        'unit', 'condition', 'image', 'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function availableStock(): int
    {
        $borrowed = $this->borrowings()
            ->where('status', 'dipinjam')
            ->sum('quantity');

        return max(0, $this->stock - $borrowed);
    }
}