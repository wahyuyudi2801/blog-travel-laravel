<header class="bg-white border-b">
    <div class="container mx-auto px-4 flex flex-col md:flex-row justify-between items-center py-10 gap-6">
        <div>
            <h1 class="font-bold text-4xl text-slate-800">Our Blog</h1>
            <p class="text-slate-500 mt-2">
                Temukan cerita perjalanan menarik dari seluruh dunia.
            </p>
        </div>
        <div class="w-full flex items-center gap-4 md:w-auto">
            <a href={{ route('post.create') }}
                class="bg-emerald-400 text-white px-6 py-2 rounded-lg font-semibold hover:bg-emerald-500 transition">Buat
                Blog</a>
            <form action={{ route('home') }} method="GET" class="flex shadow-sm">
                <input type="search" name="search" placeholder="Cari artikel..."
                    class="w-full md:w-64 px-4 py-2 border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-emerald-400 transition" />
                <button
                    class="bg-emerald-400 text-white px-6 py-2 rounded-r-lg font-semibold hover:bg-emerald-500 transition">
                    Search
                </button>
            </form>
        </div>
    </div>
</header>
