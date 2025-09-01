<div
    class="p-6 bg-gradient-to-br from-white via-gray-50 to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 rounded-xl shadow-lg flex items-center justify-between">
    <div class="flex items-center gap-4">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($this->getUser()->name) }}&background=random&color=fff"
            alt="Avatar" class="w-14 h-14 rounded-full border-2 border-indigo-500 shadow-sm">

        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white tracking-wide">
                {{ $this->getUser()->name }}
            </p>
            <p class="text-sm text-gray-500 dark:text-gray-400 italic">
                Login: {{ now()->timezone('Asia/Jakarta')->format('H:i') }} WIB
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
        @csrf
        <button type="submit"
            class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md transition-all duration-200 shadow">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 14a2 2 0 002 2h4a2 2 0 002-2V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v14z" />
            </svg>
            Keluar
        </button>
    </form>
</div>
