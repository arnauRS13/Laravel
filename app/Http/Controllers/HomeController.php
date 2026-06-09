<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Support\Facades\Auth;

// controlador principal per mostrar imatges i detalls
class HomeController extends Controller
{
    public function index()
    {
        // agafa les imatges amb el seu usuari
        $images = Image::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        // envia les dades a la vista
        return view('home', [
            'images' => $images
        ]);
    }

    public function show($id)
    {
        // agafa una imatge amb usuari, comentaris i likes
        $image = Image::with(['user', 'comments.user', 'likes'])
            ->findOrFail($id);

        // comentaris de mes antic a mes nou
        $comments = $image->comments()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        // numero de likes
        $likesCount = $image->likes()->count();

        // mira si lusuari actual ja ha fet like
        $userLike = $image->likes()
            ->where('user_id', Auth::id())
            ->exists();

        return view('image.show', [
            'image' => $image,
            'comments' => $comments,
            'likesCount' => $likesCount,
            'userLike' => $userLike,
        ]);
    }
}