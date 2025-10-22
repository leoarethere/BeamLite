<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- KONTENER UTAMA --}}
    <div class="px-4 sm:px-6 lg:px-8">

        {{-- BAGIAN HERO & PENCARIAN BARU --}}
        <x-hero-posts />
        
        {{-- PESAN HASIL PENCARIAN --}}
        @if (request('search') || request('category') || request('author'))
        <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
            <strong>{{ $posts->total() }}</strong> post ditemukan
            @if (request('search'))
                untuk pencarian '<strong>{{ request('search') }}</strong>'.
            @elseif (request('category') && $posts->total() > 0 && $posts->first()?->category)
                pada kategori '<strong>{{ $posts->first()->category->name }}</strong>'.
            @elseif (request('author') && $posts->total() > 0 && $posts->first()?->user)
                oleh penulis '<strong>{{ $posts->first()->user->name }}</strong>'.
            @endif
        </div>
        @endif

        {{-- ✅ BARU: BAGIAN FILTER DAN SORTING --}}
        <div class="flex justify-between items-center my-6 pt-2 border-t border-gray-200 dark:border-gray-700">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                Semua Postingan
            </h2>
            <form action="{{ route('posts.index') }}" method="GET" class="flex items-center gap-3">
                {{-- Input tersembunyi untuk menjaga filter yang sudah ada --}}
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if (request('author'))
                    <input type="hidden" name="author" value="{{ request('author') }}">
                @endif

                <label for="sort" class="text-sm font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">Urutkan berdasarkan:</label>
                <select name="sort" id="sort" onchange="this.form.submit()" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    <option value="latest" @selected(request('sort', 'latest') == 'latest')>Terbaru</option>
                    <option value="oldest" @selected(request('sort') == 'oldest')>Terlama</option>
                </select>
            </form>
        </div>
        
        {{-- BAGIAN DAFTAR POSTINGAN --}}
        <div class="pb-8 lg:pb-4">
            {{-- ✅ PERUBAIKAN: Mengubah grid menjadi 3 kolom untuk desktop --}}
            <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
                @forelse ($posts as $post)
                    {{-- Menggunakan komponen post-card yang sudah diperbaiki & konsisten --}}
                    <x-post-card :post="$post" />
                @empty
                    <div class="lg:col-span-3 text-center py-16">
                        <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300">Tidak Ada Postingan Ditemukan</h3>
                        <p class="text-gray-500 mt-2">Coba gunakan kata kunci lain atau hapus filter untuk melihat semua postingan.</p>
                        <a href="/posts" class="mt-6 inline-block px-5 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                            Lihat Semua Postingan
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- PAGINASI --}}
        @if ($posts->hasPages())
            <div class="mb-5">
                {{ $posts->links() }}
            </div>
        @endif

    </div> {{-- PENUTUP KONTENER UTAMA --}}

</x-layout>
