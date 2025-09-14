<div x-data="{ open: false }" class="relative w-full max-w-sm bg-white dark:bg-gray-900 rounded-lg shadow-md px-4 py-3 flex items-center gap-3 transition-all">

    {{-- Avatar --}}
    <div class="relative shrink-0">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($this->getUser()->name) }}&background=0D8ABC&color=fff"
            alt="Avatar"
            class="w-14 h-14 rounded-full border-2 border-white dark:border-gray-800 shadow ring-2 ring-indigo-500">

        {{-- Online indicator --}}
        <span class="absolute bottom-0 right-0 block w-3 h-3 bg-green-500 border-2 border-white dark:border-gray-800 rounded-full"></span>
    </div>

    {{-- Info --}}
    <div class="flex-1 min-w-0">
        <p class="text-base font-semibold text-gray-800 dark:text-white truncate">
            {{ $this->getUser()->name }}
        </p>
        <p class="text-xs text-gray-500 dark:text-gray-400 italic">
            Login: {{ now()->timezone('Asia/Jakarta')->format('H:i') }} WIB
        </p>
        {{-- <span class="inline-block mt-1 text-xs px-2 py-0.5 bg-indigo-100 dark:bg-indigo-800 text-indigo-700 dark:text-indigo-100 rounded-full">
            Admin SDI NUFIS
        </span> --}}
    </div>

    {{-- Dropdown --}}
    <div class="relative">
        <button @click="open = !open"
            class="flex items-center justify-center w-9 h-9 bg-gray-100 dark:bg-gray-800 rounded-full hover:ring-2 ring-indigo-500 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-700 dark:text-white" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 12h14M5 12l4-4m-4 4l4 4" />
            </svg>
        </button>

        {{-- Dropdown Content --}}
        <div x-show="open" x-transition @click.away="open = false"
            class="absolute right-0 mt-2 w-44 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow-lg z-50">
            <a href="admin/profile"
                class="flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                🧍 Profil Saya
            </a>
            <a href="admin/profile"
                class="flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                🔐 Ganti Password
            </a>
            <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
                @csrf
                {{-- @method('POST') --}}
                <button type="submit"
                    class="w-full text-left flex items-center px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-white transition">
                    🚪 Keluar
                </button>
            </form>
        </div>
    </div>
</div>

{{-- done --}}

