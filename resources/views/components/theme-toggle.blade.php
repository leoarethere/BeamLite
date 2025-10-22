{{-- 
    Komponen ini menggunakan Alpine.js untuk state management sederhana di sisi klien 
    dan membaca tema awal dari session Laravel untuk render pertama kali.
--}}
<div x-data="{ theme: '{{ session('theme', 'light') }}' }" class="flex items-center">
    <a href="{{ route('theme.toggle') }}" 
       @click.prevent="
            theme = (theme === 'light') ? 'dark' : 'light';
            document.documentElement.classList.remove('light', 'dark');
            document.documentElement.classList.add(theme);
            // Simpan ke localStorage agar tidak berkedip saat reload
            localStorage.setItem('theme', theme);
            // Lakukan request ke server untuk update session
            fetch('{{ route('theme.toggle') }}');
       "
       class="p-2 rounded-full text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white transition-colors"
       :aria-label="'Switch to ' + (theme === 'light' ? 'dark' : 'light') + ' mode'"
       x-tooltip.placement.bottom="`Ganti ke mode ${theme === 'light' ? 'gelap' : 'terang'}`">
        
        {{-- Ikon Matahari (Muncul saat mode gelap) --}}
        <svg x-show="theme === 'dark'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>

        {{-- Ikon Bulan (Muncul saat mode terang) --}}
        <svg x-show="theme === 'light'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>

        <span class="sr-only">Toggle Theme</span>
    </a>
</div>
