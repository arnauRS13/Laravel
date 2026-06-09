<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Support\Facades\Auth;

// controlador per afegir o treure likes duna imatge
class LikeController extends Controller
{
    public function like($imageId)
    {
        $exists = Like::where('user_id', Auth::id())
            ->where('image_id', $imageId)
            ->exists();

        if (! $exists) {
            Like::create([
                'user_id' => Auth::id(),
                'image_id' => $imageId,
            ]);
        }

        if (request()->expectsJson()) {
            return response()->json([
                'liked' => true,
            ]);
        }

        return redirect()->route('image.detail', $imageId);
    }

    public function unlike($imageId)
    {
        $like = Like::where('user_id', Auth::id())
            ->where('image_id', $imageId)
            ->first();

        if ($like) {
            $like->delete();
        }

        if (request()->expectsJson()) {
            return response()->json([
                'liked' => false,
            ]);
        }

        return redirect()->route('image.detail', $imageId);
    }
}