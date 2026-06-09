<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Support\Facades\Auth;

// controlador per afegir o treure likes duna imatge
class LikeController extends Controller
{
    public function like($imageId)
    {
        // mira si ja existeix el like
        $exists = Like::where('user_id', Auth::id())
            ->where('image_id', $imageId)
            ->exists();

        // crea el like si no existeix
        if (! $exists) {
            Like::create([
                'user_id' => Auth::id(),
                'image_id' => $imageId,
            ]);
        }

        // resposta 
        if (request()->expectsJson()) {
            return response()->json([
                'liked' => true,
            ]);
        }

        // torna al detail 
        return redirect()->route('image.detail', $imageId);
    }

    public function unlike($imageId)
    {
        // busca el like del usuari
        $like = Like::where('user_id', Auth::id())
            ->where('image_id', $imageId)
            ->first();

        // elimina el like si existeix
        if ($like) {
            $like->delete();
        }

        // resposta 
        if (request()->expectsJson()) {
            return response()->json([
                'liked' => false,
            ]);
        }

        // torna al detail
        return redirect()->route('image.detail', $imageId);
    }
}
