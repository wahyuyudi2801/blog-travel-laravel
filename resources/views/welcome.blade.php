<x-app-layout>
    <x-slot name="header">
        <x-header />
    </x-slot>

    @if (count($posts) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($posts as $post)
                <x-card :post="$post" />
            @endforeach
        @else
            <div class="text-center font-bold text-xl opacity-50">
                Blog Tidak Ada
            </div>
    @endif
    </div>
</x-app-layout>
