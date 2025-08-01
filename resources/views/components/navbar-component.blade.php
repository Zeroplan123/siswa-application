   
   {{-- SideNavbar --}}
   <button x-show="isOpen" @click="isOpen = false"  class="fixed inset-0 bg-opacity-50 z-40 lg:hidden">
        </button>
        <div class="hidden lg:block lg:relative w-64">
            <div class="bg-gray-900 text-white h-full p-4 relative">
                <div class="flex items-center mb-8">
                    <i class="fas fa-graduation-cap text-2xl mr-3 flex-shrink-0"></i>
                    <h2 class="text-xl font-bold">
                        SMKN 1 JAKARTA
                    </h2>
                </div>

                <!-- Navigation Menu -->
                <!-- Active Button: bg-gray-700 text-white, Default: text-gray-300 hover:bg-gray-700 hover:text-white -->
                <nav class="space-y-2">
                    <x-navlink-component href="/" :active="request()->is('/')" icon="fa-solid fa-house">Dashboard</x-navlink-component>
                    <x-navlink-component href="/data" :active="request()->is('data')" icon="fa-solid fa-users">Data Siswa</x-navlink-component>
                    <x-navlink-component href="/kelas" :active="request()->is('kelas')" icon="fa-solid fa-landmark">Kelas</x-navlink-component>
                    <x-navlink-component href="/nilai" :active="request()->is('nilai')" icon="fa-solid fa-graduation-cap">Nilai</x-navlink-component>
                    <x-navlink-component href="/laporan" :active="request()->is('laporan')" icon="fa-solid fa-book">Laporan</x-navlink-component>
                </nav>

                <!-- User Profile Section (Bottom) -->
                <div class="absolute bottom-4 left-4 right-4">
                    <div class="flex items-center p-3 bg-gray-800 rounded-lg">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT2jfldA28ydbeEeLJ_ranEB1-nbe9qRxGnfw&s" alt="Profile"
                            class="w-10 h-10 rounded-full flex-shrink-0">
                        <div class="ml-3">
                            <p class="text-sm font-medium">Admin User</p>
                            <p class="text-xs text-gray-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    {{-- Mobile Navbar --}}
    <div class="lg:hidden fixed inset-y-0 left-0 w-64 z-50"  x-show="isOpen" x-transition:enter="transition transform duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition transform duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
            
            <div class="bg-gray-900 text-white h-full p-4 relative">
                <div class="flex items-center mb-8">
                    <i class="fas fa-graduation-cap text-2xl mr-3 flex-shrink-0"></i>
                    <h2 class="text-xl font-bold">
                        SMKN 1 JAKARTA
                    </h2>
                </div>
                
                <!-- Navigation Menu -->
                <!-- Active Button: bg-gray-700 text-white, Default: text-gray-300 hover:bg-gray-700 hover:text-white -->
                <nav class="space-y-2">
                    <x-navlink-mobile-component href="/" :active="request()->is('/')" icon="fa-solid fa-house">Dashboard</x-navlink-component>
                    <x-navlink-mobile-component href="/data" :active="request()->is('data')" icon="fa-solid fa-users">Data Siswa</x-navlink-component>
                    <x-navlink-mobile-component href="/kelas" :active="request()->is('kelas')" icon="fa-solid fa-landmark">Kelas</x-navlink-component>
                    <x-navlink-mobile-component href="/nilai" :active="request()->is('nilai')" icon="fa-solid fa-graduation-cap">Nilai</x-navlink-component>
                    <x-navlink-mobile-component href="/laporan" :active="request()->is('/laporan')" icon="fa-solid fa-book">Laporan</x-navlink-component>
                </nav>


                <div class="absolute bottom-4 left-4 right-4">
                    <div class="flex items-center p-3 bg-gray-800 rounded-lg">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT2jfldA28ydbeEeLJ_ranEB1-nbe9qRxGnfw&s" alt="Profile"
                            class="w-10 h-10 rounded-full flex-shrink-0">
                        <div class="ml-3">
                            <p class="text-sm font-medium">Admin User</p>
                            <p class="text-xs text-gray-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-1 overflow-auto">
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">

