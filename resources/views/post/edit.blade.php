<x-app-layout>
    <x-slot name="title">Tulis Blog</x-slot>
    <x-slot name="style">
        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

        <style>
            /* Styling agar Quill senada dengan Tailwind */
            .ql-container {
                border-bottom-left-radius: 0.75rem;
                border-bottom-right-radius: 0.75rem;
                font-family: inherit;
            }

            .ql-toolbar {
                border-top-left-radius: 0.75rem;
                border-top-right-radius: 0.75rem;
                background-color: #f8fafc;
            }

            .ql-editor {
                min-height: 200px;
                font-size: 1rem;
            }
        </style>
    </x-slot>

    <main class="container mx-auto px-4 pb-20">
        <div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-100">
            <form id="blogForm" class="space-y-6" action={{ route('post.update', $post->id) }} method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Thumbnail</label>
                    <img id="thumbnail-preview" src="/thumbnails/{{ $post->thumbnail }}" alt="{{ $post->title }}">
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/jpg,image/png,image/jpeg"
                        class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer" />
                    @error('thumbnail')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Judul</label>
                    <input name="title" type="text" placeholder="Judul artikel..."
                        value="{{ old('title') ?? $post->title }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-400 focus:outline-none">
                        @error('title')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Konten Cerita</label>
                    <div id="editor">
                    {!! old('content') ?? $post->content !!}
                    </div>
                    <input type="hidden" value="{{ old('content') }}" name="content" id="content">
                    @error('content')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-emerald-500 text-white font-bold py-3 rounded-xl hover:bg-emerald-600 transition shadow-lg shadow-emerald-100">
                    Publikasikan (Edit)
                </button>
            </form>
        </div>
    </main>

    <x-slot name="script">
        <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

        <script>
            // Konfigurasi Toolbar Minimalis
            var toolbarOptions = [
                [{
                    'header': [1, 2, 3, false]
                }], // Headings
                ['bold', 'italic'], // Bold & Italic
                [{
                    'list': 'ordered'
                }, {
                    'list': 'bullet'
                }], // Lists
                ['link'], // Links
                ['clean'] // Remove formatting
            ];

            var quill = new Quill('#editor', {
                modules: {
                    toolbar: toolbarOptions
                },
                theme: 'snow',
                placeholder: 'Tuliskan pengalamanmu di sini...'
            });

            // Logika saat form disubmit
            const form = document.getElementById('blogForm');
            form.onsubmit = function() {
                // Ambil konten dari Quill (format HTML)
                var content = document.querySelector('input[name=content]');
                content.value = quill.root.innerHTML;

                console.log("Data yang akan dikirim:", content.value);
                // alert("Cek console log untuk melihat hasil HTML!");
                // return false; // Batalkan submit asli untuk demo
            };

            // Preview thumbnail
            const thumbnailInput = document.getElementById('thumbnail');
            const thumbnailPreview = document.getElementById('thumbnail-preview');

            thumbnailInput.addEventListener('change', function() {
                const selectedFile = thumbnailInput.files[0];
                if (selectedFile) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        thumbnailPreview.src = event.target.result;
                    };
                    reader.readAsDataURL(selectedFile);
                }
            });
        </script>
    </x-slot>

</x-app-layout>
