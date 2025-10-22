<x-dashboard-layout>
    <x-slot:title>Buat Postingan Baru</x-slot:title>

    <div class="pb-6"
        x-data="{
            title: '{{ old('title') }}',
            slug: '{{ old('slug') }}',
            
            generateSlug() {
                this.slug = this.title
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim();
            }
        }"
    >
        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mb-8 pt-2">
            <div>
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white">
                    Buat Postingan Baru
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Tulis artikel baru untuk blog Anda
                </p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            <form action="{{ route('dashboard.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="p-6 space-y-6">

                    {{-- Error Summary --}}
                    @if ($errors->any())
                        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-300 dark:border-red-900" role="alert">
                            <div class="font-medium mb-2">Oops! Ada beberapa kesalahan:</div>
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    {{-- Judul --}}
                    <div>
                        <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Judul Postingan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                            name="title" 
                            id="title" 
                            x-model="title"
                            @input.debounce.500ms="generateSlug()"
                            class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white {{ $errors->has('title') ? 'border-red-500' : 'border-gray-300' }}" 
                            placeholder="Masukkan judul postingan..." 
                            value="{{ old('title') }}" 
                            required
                            autofocus>
                        @error('title')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Judul akan otomatis diubah menjadi slug URL
                        </p>
                    </div>

                    {{-- Slug --}}
                    <div>
                        <label for="slug" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Slug URL <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <input type="text" 
                                   name="slug" 
                                   id="slug" 
                                   x-model="slug"
                                   class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white {{ $errors->has('slug') ? 'border-red-500' : 'border-gray-300' }}" 
                                   placeholder="slug-url-postingan" 
                                   value="{{ old('slug') }}" 
                                   required>
                            <button type="button" 
                                    @click="generateSlug()"
                                    class="px-4 py-2.5 text-sm font-medium text-white bg-gray-600 rounded-lg hover:bg-gray-700 whitespace-nowrap">
                                Generate
                            </button>
                        </div>
                        @error('slug')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            URL: <span class="font-mono" x-text="`/posts/${slug || 'slug-anda'}`"></span>
                        </p>
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label for="category_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" 
                                id="category_id" 
                                class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white {{ $errors->has('category_id') ? 'border-red-500' : 'border-gray-300' }}" 
                                required>
                            <option value="">Pilih Kategori...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konten --}}
                    <div>
                        <label for="body" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Konten Postingan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="body" 
                                  id="body" 
                                  rows="15" 
                                  class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white {{ $errors->has('body') ? 'border-red-500' : 'border-gray-300' }}" 
                                  placeholder="Tulis konten postingan Anda di sini..." 
                                  required>{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            💡 Tip: Anda dapat menggunakan Markdown atau HTML di konten
                        </p>
                    </div>

                    {{-- Featured Image (Optional) --}}
                    <div x-data="{ preview: null }">
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Gambar Unggulan (Opsional)
                        </label>
                        
                        {{-- Preview --}}
                        <div class="mb-3" x-show="preview">
                            <div class="relative w-full max-w-md">
                                <img :src="preview" class="w-full h-48 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600">
                                <button type="button" 
                                        @click="preview = null; $refs.fileInput.value = ''"
                                        class="absolute top-2 right-2 p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- File Input --}}
                        <input type="file" 
                               name="featured_image" 
                               id="featured_image"
                               x-ref="fileInput"
                               @change="preview = URL.createObjectURL($event.target.files[0])"
                               accept="image/png, image/jpeg, image/jpg, image/webp"
                               class="block w-full text-sm text-gray-900 border rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 {{ $errors->has('featured_image') ? 'border-red-500' : 'border-gray-300' }}">
                        
                        @error('featured_image')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                        
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            PNG, JPG, WEBP (MAX. 2MB). Ukuran recommended: 1200x630px
                        </p>
                    </div>

                    {{-- Excerpt (Optional) --}}
                    <div>
                        <label for="excerpt" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Ringkasan (Opsional)
                        </label>
                        <textarea name="excerpt" 
                                  id="excerpt" 
                                  rows="3" 
                                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" 
                                  placeholder="Ringkasan singkat untuk preview postingan...">{{ old('excerpt') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Jika kosong, akan otomatis diambil dari 150 karakter pertama konten
                        </p>
                    </div>

                    {{-- Meta & Status --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Status --}}
                        <div>
                            <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Status Publikasi
                            </label>
                            <select name="status" 
                                    id="status" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>

                        {{-- Published Date --}}
                        <div>
                            <label for="published_at" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Tanggal Publikasi
                            </label>
                            <input type="datetime-local" 
                                   name="published_at" 
                                   id="published_at" 
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" 
                                   value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Kosongkan untuk menggunakan waktu saat ini
                            </p>
                        </div>
                    </div>

                    {{-- Meta Tags (SEO) --}}
                    <details class="border border-gray-200 dark:border-gray-700 rounded-lg">
                        <summary class="px-4 py-3 cursor-pointer font-medium text-gray-900 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700">
                            SEO & Meta Tags (Opsional)
                        </summary>
                        <div class="p-4 space-y-4 border-t border-gray-200 dark:border-gray-700">
                            <div>
                                <label for="meta_title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Meta Title
                                </label>
                                <input type="text" 
                                       name="meta_title" 
                                       id="meta_title" 
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400" 
                                       placeholder="Judul untuk mesin pencari" 
                                       value="{{ old('meta_title') }}">
                            </div>
                            <div>
                                <label for="meta_description" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Meta Description
                                </label>
                                <textarea name="meta_description" 
                                          id="meta_description" 
                                          rows="2" 
                                          class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400" 
                                          placeholder="Deskripsi untuk mesin pencari (155-160 karakter)">{{ old('meta_description') }}</textarea>
                            </div>
                        </div>
                    </details>

                </div>
                
                {{-- Action Buttons --}}
                <div class="flex items-center justify-between p-6 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 rounded-b-lg">
                    <a href="{{ route('dashboard.posts.index') }}" 
                       class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Batal
                    </a>
                    <div class="flex gap-3">
                        <button type="submit" 
                                name="action" 
                                value="draft"
                                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Simpan sebagai Draft
                        </button>
                        <button type="submit" 
                                name="action" 
                                value="publish"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-colors">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Publikasikan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TinyMCE atau Editor lainnya (Optional) --}}
    @push('scripts')
    <script src="https://cdn.tiny.cloud/1/YOUR_API_KEY/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#body',
            height: 500,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family:Inter,sans-serif; font-size:14px }',
            skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
            content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default'
        });
    </script>
    @endpush

</x-dashboard-layout>