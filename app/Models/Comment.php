<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    // camps que es poden omplir
    protected $fillable = [
        'user_id',
        'image_id',
        'content',
    ];

    // usuari del comentari
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // imatge del comentari
    public function image(): BelongsTo
    {
        return $this->belongsTo(Image::class);
    }
}