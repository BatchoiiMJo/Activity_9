<x-app-layout>
    <main class="min-h-screen flex flex-col items-center p-5">
        <!-- First Row -->
        <div class="w-full max-w-3xl mb-8">
            <div class="bg-white rounded-xl shadow-lg p-10 text-center group">
                <h1 class="text-4xl font-bold text-laravel-red mb-8">Welcome to Laravel</h1>
                
                <a href="{{ route('biodata') }}" 
                class="inline-block px-10 py-4 text-xl font-semibold text-white bg-gradient-to-r from-[#FF2D20] to-[#FB503B] rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 hover:opacity-90">
                    View My Bio Data
                </a>
                
                <div class="mt-8 text-indigo-600 text-xl opacity-0 h-0 overflow-hidden group-hover:opacity-100 group-hover:h-auto group-hover:pt-5 group-hover:border-t-2 group-hover:border-light-red transition-all duration-500">
                    🚀 Welcome to our amazing Laravel application! 🎉
                </div>
            </div>
        </div>

        <!-- Second Row -->
        <div class="w-full max-w-3xl">
            <div class="bg-white rounded-lg border border-gray-100 hover:shadow-sm transition-shadow p-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4 text-center">When I'm Coding</h3>
                <div class="max-w-xs mx-auto">
                    <img 
                        src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExajlmZzkzamJtZzlkNXo5bWxhNXVzcGF4cmM0b2E1bm5jc3dvc2dxdCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/bGgsc5mWoryfgKBx1u/giphy.gif" 
                        alt="coding"
                        class="w-full h-auto rounded-lg"
                        loading="lazy"
                    >
                </div>
                <p class="mt-3 text-sm text-gray-500 text-center">Coding is so much fun! 🚀</p>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>

</x-app-layout>
