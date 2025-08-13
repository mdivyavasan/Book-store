<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['title','author','isbn','description','category_id','price','is_available','cover','published_at'];
     protected $casts = [
        'is_available' => 'boolean',
        'published_at' => 'date',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
