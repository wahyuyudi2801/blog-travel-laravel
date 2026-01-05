@props(['post'])

<article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition duration-300">
    <img src="/thumbnails/{{ $post->thumbnail }}" alt={{ $post->title }} class="w-full h-48 object-cover" />
    <div class="p-6">
        <a href={{ route('post.show', $post->id) }}>
            <h2 class="text-xl font-bold text-slate-800 mt-2 mb-3 hover:text-emerald-500 cursor-pointer">
                {{ $post->title }}
            </h2>
        </a>
        <div class="text-slate-600 text-sm leading-relaxed mb-4">
            {!! Str::limit($post->content, 100, '...') !!}
        </div>
        <div class="flex items-center text-xs text-slate-400 font-medium">
            <span>{{ $post->created_at->format('d M Y • H:i') }}</span>
        </div>
    </div>
</article>
