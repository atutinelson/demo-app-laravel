<nav class="bg-black backdrop-blur-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="text-2xl font-bold leading-none inline-flex">
                <span class="text-white text-md md:text-xl">Mzuka</span>
                <span class="text-green-400 text-md md:text-xl">tips</span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ url('/') }}" class="font-medium text-white hover:text-green-400">
                    Home
                </a>

                {{-- Premium Tips --}}
                <div class="relative group">
                    <button class="flex items-center gap-1 font-medium text-white hover:text-green-400">
                        Premium Tips
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        class="absolute left-0 mt-2 hidden group-hover:block bg-black border border-gray-700 rounded-md shadow-lg w-48">
                        <a href="#" class="block px-4 py-2 text-white hover:bg-gray-800">Silver Plan</a>
                        <a href="#" class="block px-4 py-2 text-white hover:bg-gray-800">Gold Plan</a>
                        <a href="#" class="block px-4 py-2 text-white hover:bg-gray-800">Platinum Plan</a>
                    </div>
                </div>

                {{-- Jackpots --}}
                <div class="relative group">
                    <button class="flex items-center gap-1 font-medium text-white hover:text-green-400">
                        Jackpots
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        class="absolute left-0 mt-2 hidden group-hover:block bg-black border border-gray-700 rounded-md shadow-lg w-52">
                        <a href="#" class="block px-4 py-2 text-white hover:bg-gray-800">SportPesa Jackpot</a>
                        <a href="#" class="block px-4 py-2 text-white hover:bg-gray-800">Betika Jackpot</a>
                    </div>
                </div>

                <a href="#" class="font-medium text-white hover:text-green-400">FindMyTip</a>
                <a href="#" class="font-medium text-white hover:text-green-400">Blog</a>
            </div>

            {{-- Mobile Menu Button --}}
            <button class="md:hidden" onclick="openSidebar()">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

        </div>
    </div>
</nav>

{{-- Overlay --}}
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/60 z-40 hidden md:hidden"
     onclick="closeSidebar()">
</div>

{{-- Mobile Sidebar (RIGHT SIDE) --}}
<aside id="mobile-sidebar"
       class="fixed top-0 right-0 h-full w-72 bg-black z-50
              transform translate-x-full transition-transform duration-300 md:hidden">

    {{-- Sidebar Header --}}
    <div class="flex items-center justify-between px-4 py-4 border-b border-gray-700">
        <span class="text-xl font-bold inline-flex leading-none">
            <span class="text-white">Mzuka</span>
            <span class="text-green-400">tips</span>
        </span>

        <button onclick="closeSidebar()">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Sidebar Links --}}
    <nav class="px-4 py-6 space-y-4 text-white">

        <a href="{{ url('/') }}" class="block font-medium">Home</a>

        {{-- Premium Tips submenu --}}
        <div>
            <button onclick="toggleSubmenu('premium-submenu')"
                    class="w-full flex items-center justify-between font-medium">
                Premium Tips
                <svg class="w-4 h-4 transform transition-transform" id="premium-icon"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="premium-submenu" class="mt-2 ml-4 space-y-2 hidden">
                <a href="#" class="block text-sm text-gray-300">Silver Plan</a>
                <a href="#" class="block text-sm text-gray-300">Gold Plan</a>
                <a href="#" class="block text-sm text-gray-300">Platinum Plan</a>
            </div>
        </div>

        {{-- Jackpots submenu --}}
        <div>
            <button onclick="toggleSubmenu('jackpot-submenu')"
                    class="w-full flex items-center justify-between font-medium">
                Jackpots
                <svg class="w-4 h-4 transform transition-transform" id="jackpot-icon"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="jackpot-submenu" class="mt-2 ml-4 space-y-2 hidden">
                <a href="#" class="block text-sm text-gray-300">SportPesa Jackpot</a>
                <a href="#" class="block text-sm text-gray-300">Betika Jackpot</a>
            </div>
        </div>

        <a href="#" class="block font-medium">FindMyTip</a>
        <a href="#" class="block font-medium">Blog</a>
    </nav>
</aside>

{{-- JS --}}
<script>
    function openSidebar() {
        document.getElementById('mobile-sidebar').classList.remove('translate-x-full');
        document.getElementById('sidebar-overlay').classList.remove('hidden');
    }

    function closeSidebar() {
        document.getElementById('mobile-sidebar').classList.add('translate-x-full');
        document.getElementById('sidebar-overlay').classList.add('hidden');
    }

    function toggleSubmenu(id) {
        const submenu = document.getElementById(id);
        submenu.classList.toggle('hidden');
    }
</script>
