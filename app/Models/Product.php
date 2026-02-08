<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'stock'
    ];

    protected $guarded = ['image'];
    
    protected $casts = [
        'name' => 'string',
        'description' => 'string',
        'price' => 'decimal:2',
        'category_id' => 'integer',
        'stock' => 'integer',
        'image' => 'string',
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function inFavorites(int $userId){
        return Favorite::query()->where('user_id', $userId)->exists();
    }
}
