<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// controlador per gestionar comentaris dels usuaris
class CommentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'image_id' => ['required', 'integer', 'exists:images,id'],
            'content' => ['required', 'string'],
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'image_id' => $data['image_id'],
            'content' => $data['content'],
        ]);

        return redirect()->route('image.detail', $data['image_id']);
    }

    public function edit($id)
    {
        $comment = Comment::findOrFail($id);

        // nomes el propietari el pot editar
        if ($comment->user_id != Auth::id()) {
            return redirect()->route('image.detail', $comment->image_id);
        }

        return view('comment.edit', [
            'comment' => $comment,
        ]);
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        // nomes el propietari el pot actualitzar
        if ($comment->user_id != Auth::id()) {
            return redirect()->route('image.detail', $comment->image_id);
        }

        $data = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $comment->update([
            'content' => $data['content'],
        ]);

        return redirect()->route('image.detail', $comment->image_id);
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        // nomes el propietari el pot eliminar
        if ($comment->user_id != Auth::id()) {
            return redirect()->route('image.detail', $comment->image_id);
        }

        $imageId = $comment->image_id;
        $comment->delete();

        return redirect()->route('image.detail', $imageId);
    }
}