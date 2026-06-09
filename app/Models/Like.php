<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    use HasFactory;

    // camps que es poden omplir
    protected $fillable = [
        'user_id',
        'image_id',
    ];

    // usuari del like
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // imatge del like
    public function image(): BelongsTo
    {
        return $this->belongsTo(Image::class);
    }
}