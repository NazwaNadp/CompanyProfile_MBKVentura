<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'section',
        'title',
        'content',
        'image',
        'order',
    ];

    public function imageUrl(): string
    {
        return $this->image
            ? asset('uploads/profiles/'.$this->image)
            : asset('images/placeholder-profile.jpg');
    }
}
