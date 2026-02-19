<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    use HasFactory;
    protected $fillable = ['image', 'title', 'description'];
    public function news()
    {
        return $this->hasMany(News::class);
    }
}
