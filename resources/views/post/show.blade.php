<x-app-layout>
    <div class="max-w-3xl mx-auto">

        <header class="mb-8">
            <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight mb-6">
                {{ $post->title }}
            </h1>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4 text-slate-500">
                    <img src="https://i.pravatar.cc/150?u=author" alt="Author"
                        class="w-12 h-12 rounded-full border-2 border-emerald-400" />
                    <div>
                        <p class="font-bold text-slate-800 text-sm">{{ $post->user->name }}</p>
                        <p class="text-xs">Diterbitkan pada {{ $post->created_at->format('d M Y • H:i') }}</p>
                    </div>
                </div>
                @if ($post->user_id == Auth::id())
                    <div class="flex items-center gap-4">
                        <a href={{ route('post.edit', $post->id) }}
                            class="bg-yellow-500 px-4 py-2 rounded text-white">Edit</a>
                        <a href={{ route('post.destroy', $post->id) }}
                            onclick="
                            event.preventDefault();
                            if(confirm('Apakah anda yakin ingin menghapus cerita ini?')) {
                                document.getElementById('form-destroy').submit();
                            }
                        "
                            class="bg-red-500 px-4 py-2 rounded text-white">Hapus</a>
                        <form method="POST" action={{ route('post.destroy', $post->id) }} id="form-destroy">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                @endif
            </div>
        </header>

        <img src="/thumbnails/{{$post->thumbnail}}"
            alt={{$post->title}} class="w-full h-[400px] object-cover rounded-2xl shadow-lg mb-10" />

        <article class="prose prose-slate lg:prose-xl max-w-none leading-relaxed text-lg text-slate-700">
            {!! $post->content !!}
        </article>

        <hr class="my-12 border-slate-200" />

        <section id="comments">
            <h3 class="text-2xl font-bold text-slate-900 mb-8 flex items-center gap-2">
                Komentar
                <span
                    class="bg-slate-200 text-slate-600 text-sm px-2 py-1 rounded-md">{{ $post->comments->count() }}</span>
            </h3>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100 mb-10">
                <h4 class="font-bold mb-4">Tinggalkan Komentar</h4>
                <form action={{ route('comment.store') }} method="POST" class="space-y-4">
                    @csrf
                    <textarea rows="4" name="comment" placeholder="Bagikan pemikiranmu..."
                        class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-emerald-400 focus:outline-none"></textarea>
                    @error('comment')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <input type="hidden" name="post_id" value="{{ $post->id }}" />
                    <button type="submit"
                        class="bg-emerald-500 text-white px-8 py-2 rounded-lg font-bold hover:bg-emerald-600 transition shadow-lg shadow-emerald-200">
                        Kirim Komentar
                    </button>
                </form>
            </div>

            <div class="space-y-8">
                @if ($post->comments->count() > 0)
                    @foreach ($post->comments as $comment)
                        <div class="flex gap-4">
                            <img src="https://i.pravatar.cc/150?u=user1" alt="User"
                                class="w-10 h-10 rounded-full shrink-0" />
                            <div class="flex-1 bg-white p-5 rounded-2xl shadow-sm border border-slate-50">
                                <div class="flex justify-between items-center mb-2">
                                    <h5 class="font-bold text-slate-800">{{ $comment->user->name }}</h5>
                                    <span
                                        class="text-xs text-slate-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    {{ $comment->comment }}
                                </p>
                                <button class="mt-3 text-xs font-bold text-emerald-500 hover:text-emerald-700">
                                    Balas
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </section>
    </div>

</x-app-layout>
