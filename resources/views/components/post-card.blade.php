@props(['post'])

{{-- ✅ PERUBAIKAN: Tambahkan 'overflow-hidden' dan 'flex' untuk layout kartu yang lebih baik --}}
<article class="bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700 overflow-hidden flex flex-col group">
    
    {{-- ✅ BARU: Bagian untuk menampilkan gambar unggulan --}}
    <a href="{{ route('posts.show', $post->slug) }}" class="block">
        @if ($post->featured_image)
            <img src="{{ Storage::url($post->featured_image) }}" alt="Gambar untuk {{ $post->title }}" class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300 ease-in-out">
        @else
            {{-- Placeholder jika tidak ada gambar --}}
            <div class="w-full h-56 flex items-center justify-center bg-gray-100 dark:bg-gray-700">
                <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        @endif
    </a>

    {{-- ✅ PERUBAIKAN: Konten dibungkus dalam div dengan padding dan flex-grow --}}
    <div class="p-6 flex flex-col flex-grow">
        {{-- Konten utama yang akan mengisi sisa ruang --}}
        <div class="flex-grow">
            <div class="flex justify-between items-center mb-5 text-gray-500">
                @if ($post->category)
                    <span class="text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded {{ $post->category->color_classes }}">
                        <a href="{{ route('categories.show', $post->category) }}" class="hover:underline font-medium">
                            {{ $post->category->name }}
                        </a>
                    </span>
                @endif
                <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
            </div>
            <h2 class="hover:underline mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                <a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a>
            </h2>
            <p class="mb-5 font-light text-gray-500 dark:text-gray-400 line-clamp-3">
                {{ $post->excerpt }}
            </p>
        </div>
        
        {{-- Bagian bawah kartu (penulis dan link) --}}
        <div class="flex justify-between items-center mt-auto pt-4">
            @if ($post->user)
                <div class="flex items-center space-x-4">
                    <img class="w-7 h-7 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&background=random&color=fff" alt="{{ $post->user->name }}'s avatar" />
                    <span class="font-medium dark:text-white">
                        <a href="/posts?author={{ $post->user->username }}" class="hover:underline">
                            {{ $post->user->name }}
                        </a>
                    </span>
                </div>
            @else
                 <div class="flex items-center space-x-4">
                     <span class="text-sm text-gray-500 dark:text-gray-400">Penulis tidak diketahui</span>
                </div>
            @endif
            
            <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center font-medium text-primary-600 dark:text-primary-500 hover:underline">
                Baca selengkapnya
                <svg class="ml-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </a>
        </div>
    </div>
</article>
