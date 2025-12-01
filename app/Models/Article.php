<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    // Gunakan UUID (string) sebagai primary key
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'title',
        'image',
        'deskripsi',
        'slug',
    ];

    // Generate UUID saat membuat artikel baru
    public static function boot()
    {
        parent::boot();
        static::creating(function ($article) {
            if (empty($article->{$article->getKeyName()})) {
                $article->{$article->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
