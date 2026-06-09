<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">
        <div class="bg-white shadow-md rounded-xl p-6 mb-8">
            <h2 class="text-2xl font-bold mb-4">pujar imatge</h2>

            <form action="{{ route('image.store') }}" method="post" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <input type="file" name="image" class="block w-full border rounded-lg p-2">
                </div>

                <div>
                    <textarea
                        name="description"
                        rows="4"
                        placeholder="descripcio"
                        class="w-full border rounded-lg p-3"
                    ></textarea>
                </div>

                <div>
                    <button
                        type="submit"
                        class="bg-black text-white px-4 py-2 rounded-lg hover:opacity-90"
                    >
                        pujar imatge
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            @foreach ($images as $image)
                <div class="bg-white shadow-md rounded-xl overflow-hidden">
                    <div class="p-4 border-b">
                        <p class="font-semibold text-lg">{{ $image->user->name }}</p>
                    </div>

                    <a href="{{ route('image.detail', $image->id) }}">
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="imatge"
                            class="w-full max-h-[500px] object-cover"
                        >
                    </a>

                    <div class="p-4 space-y-2">
                        <p class="text-gray-800">{{ $image->description }}</p>
                        <p class="text-sm text-gray-500">{{ $image->created_at }}</p>

                        @if ($image->user_id == Auth::id())
                            <div class="flex items-center gap-4 pt-2">
                                <a
                                    href="{{ route('image.edit', $image->id) }}"
                                    class="text-blue-600 hover:underline"
                                >
                                    editar imatge
                                </a>

                                <form action="{{ route('image.destroy', $image->id) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button
                                        type="submit"
                                        class="text-red-600 hover:underline"
                                    >
                                        eliminar imatge
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $images->links() }}
        </div>
    </div>
</x-app-layout>