<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
    ];

    public function imageUrl(): string
    {
        return $this->image
            ? asset('uploads/gallery/'.$this->image)
            : asset('images/placeholder-gallery.jpg');
    }
}
