  <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">

                        <button @click="isOpen = !isOpen"
                                class="lg:hidden mr-4 text-gray-500 hover:text-gray-700 transition-colors duration-200">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <!-- Page Title -->
                        <h1 class="text-2xl font-bold text-gray-800">
                            {{ $slot }}
                        </h1>
                    </div>
                </div>
            </header>

<nav class="mb-6 mt-6 text-sm text-gray-600 ">
    <ol class="flex space-x-2">
        <li><a href="/" class="hover:text-blue-600 transition-colors duration-200">Home</a></li>
        <li><span class="mx-2">/</span></li>
        <li class="text-gray-800 font-medium">{{ $slot }}</li>
    </ol>
</nav>