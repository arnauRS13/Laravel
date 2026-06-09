<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

// controlador per gestionar les imatges pujar, editar i eliminar
class ImageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            'description' => ['nullable', 'string'],
        ]);

        $path = $request->file('image')->store('images', 'public');

        Image::create([
            'user_id' => Auth::id(),
            'image_path' => $path,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('home');
    }

    public function edit($id)
    {
        $image = Image::findOrFail($id);

        // nomes el propietari la pot editar
        if ($image->user_id != Auth::id()) {
            return redirect()->route('home');
        }

        return view('image.edit', [
            'image' => $image,
        ]);
    }

    public function update(Request $request, $id)
    {
        $image = Image::findOrFail($id);

        // nomes el propietari la pot actualitzar
        if ($image->user_id != Auth::id()) {
            return redirect()->route('home');
        }

        $data = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'description' => ['nullable', 'string'],
        ]);

        // si puja una imatge nova, esborrem la vella
        if ($request->hasFile('image')) {
            if ($image->image_path) {
                Storage::disk('public')->delete($image->image_path);
            }

            $data['image_path'] = $request->file('image')->store('images', 'public');
        }

        $image->update([
            'image_path' => $data['image_path'] ?? $image->image_path,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('home');
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);

        // nomes el propietari la pot eliminar
        if ($image->user_id != Auth::id()) {
            return redirect()->route('home');
        }

        // esborra el fitxer del storage
        if ($image->image_path) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()->route('home');
    }
}