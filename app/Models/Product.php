<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Size;
use App\Models\Color;
use App\Models\Category;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'detail',
        'price',
        'image',
        'size',
        'category',
        'color',
        'status'
    ];

    // Return size names from IDs
    public function getSizeNamesAttribute()
    {
        $ids = explode(',', $this->size ?? '');
        return Size::whereIn('id', $ids)->pluck('name')->toArray();
    }

    // Return color names from IDs
    public function getColorNamesAttribute()
    {
        $ids = explode(',', $this->color ?? '');
        return Color::whereIn('id', $ids)->pluck('name')->toArray();
    }

    // Return category names from IDs
    public function getCategoryNamesAttribute()
    {
        $ids = explode(',', $this->category ?? '');
        return Category::whereIn('id', $ids)->pluck('name')->toArray();
    }
    
}
