<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="bg-white shadow-md rounded-xl p-6">
            <h2 class="text-2xl font-bold mb-6">editar imatge</h2>

            <form action="{{ route('image.update', $image->id) }}" method="post" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('put')

                <div>
                    <p class="font-medium mb-2">imatge actual</p>
                    <img
                        src="{{ asset('storage/' . $image->image_path) }}"
                        alt="imatge"
                        class="w-full max-h-[450px] object-cover rounded-xl border"
                    >
                </div>

                <div>
                    <label class="block font-medium mb-2">canviar imatge</label>
                    <input
                        type="file"
                        name="image"
                        class="block w-full border rounded-lg p-2"
                    >
                </div>

                <div>
                    <label class="block font-medium mb-2">descripcio</label>
                    <textarea
                        name="description"
                        rows="4"
                        class="w-full border rounded-lg p-3"
                    >{{ old('description', $image->description) }}</textarea>
                </div>

                <div>
                    <button
                        type="submit"
                        class="bg-black text-white px-4 py-2 rounded-lg hover:opacity-90"
                    >
                        guardar canvis
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>