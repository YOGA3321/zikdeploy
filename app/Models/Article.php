<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    /**
     * Tentukan field yang boleh diisi
     */
    protected $fillable = [
        'title',
        'content',
    ];
}
