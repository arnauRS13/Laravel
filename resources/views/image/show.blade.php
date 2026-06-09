<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="bg-white shadow-md rounded-xl overflow-hidden mb-8">
            <div class="p-4 border-b">
                <p class="font-semibold text-lg">{{ $image->user->name }}</p>
            </div>

            <img
                src="{{ asset('storage/' . $image->image_path) }}"
                alt="imatge"
                class="w-full max-h-[600px] object-cover"
            >

            <div class="p-6 space-y-3">
                <p class="text-gray-800 text-lg">{{ $image->description }}</p>
                <p class="text-sm text-gray-500">{{ $image->created_at }}</p>

                <div class="flex items-center gap-4 pt-2">
                    <p class="font-medium">likes: <span id="likes-count">{{ $likesCount }}</span></p>

                    <button
                        type="button"
                        id="like-btn"
                        data-liked="{{ $userLike ? '1' : '0' }}"
                        class="px-4 py-2 rounded-lg border hover:bg-gray-100"
                    >
                        {{ $userLike ? '❤️ unlike' : '🤍 like' }}
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-xl p-6 mb-8">
            <h3 class="text-xl font-bold mb-4">afegir comentari</h3>

            <form action="{{ route('comment.store') }}" method="post" class="space-y-4">
                @csrf

                <input type="hidden" name="image_id" value="{{ $image->id }}">

                <div>
                    <textarea
                        name="content"
                        rows="4"
                        placeholder="escriu un comentari"
                        class="w-full border rounded-lg p-3"
                    ></textarea>
                </div>

                <div>
                    <button
                        type="submit"
                        class="bg-black text-white px-4 py-2 rounded-lg hover:opacity-90"
                    >
                        comentar
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white shadow-md rounded-xl p-6">
            <h3 class="text-xl font-bold mb-6">comentaris</h3>

            <div class="space-y-4">
                @forelse ($comments as $comment)
                    <div class="border rounded-xl p-4">
                        <p class="font-semibold">{{ $comment->user->name }}</p>
                        <p class="text-gray-800 mt-2">{{ $comment->content }}</p>
                        <p class="text-sm text-gray-500 mt-2">{{ $comment->created_at }}</p>

                        @if ($comment->user_id == Auth::id())
                            <div class="flex items-center gap-4 mt-3">
                                <a
                                    href="{{ route('comment.edit', $comment->id) }}"
                                    class="text-blue-600 hover:underline"
                                >
                                    editar
                                </a>

                                <form action="{{ route('comment.destroy', $comment->id) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button
                                        type="submit"
                                        class="text-red-600 hover:underline"
                                    >
                                        eliminar
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">no hi ha comentaris</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('like-btn')
            const count = document.getElementById('likes-count')

            btn.addEventListener('click', async function () {
                const liked = btn.getAttribute('data-liked') === '1'

                const url = liked
                    ? "{{ route('image.unlike', $image->id) }}"
                    : "{{ route('image.like', $image->id) }}"

                const method = liked ? 'DELETE' : 'POST'

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                })

                if (response.ok) {
                    let current = parseInt(count.textContent)

                    if (liked) {
                        count.textContent = current - 1
                        btn.textContent = '🤍 like'
                        btn.setAttribute('data-liked', '0')
                    } else {
                        count.textContent = current + 1
                        btn.textContent = '❤️ unlike'
                        btn.setAttribute('data-liked', '1')
                    }
                }
            })
        })
    </script>
</x-app-layout>