<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <div class="bg-white shadow-md rounded-xl p-6">
            <h2 class="text-2xl font-bold mb-6">editar comentari</h2>

            <form action="{{ route('comment.update', $comment->id) }}" method="post" class="space-y-5">
                @csrf
                @method('put')

                <div>
                    <textarea
                        name="content"
                        rows="5"
                        class="w-full border rounded-lg p-3"
                    >{{ old('content', $comment->content) }}</textarea>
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