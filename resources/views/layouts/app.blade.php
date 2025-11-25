<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Twitter Clone')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/buttons.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="bg-gray-50">
    <!-- Mobile Menu Toggle -->
    <div class="md:hidden fixed top-4 left-4 z-50">
        <button id="menuToggle" class="p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/>
            </svg>
        </button>
    </div>

    <div class="flex min-h-screen bg-white">
        <!-- Sidebar Navigation -->
        <nav id="sidebar" class="w-64 bg-white border-r border-gray-200 fixed md:sticky h-screen top-0 overflow-y-auto transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
            <div class="p-4">
                <a href="{{ route('tweets.index') }}" class="flex items-center space-x-2 text-2xl font-bold text-blue-500 hover:text-blue-600 transition">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.643 4.937c-.835.37-1.732.62-2.675.733.962-.576 1.7-1.49 2.048-2.578-.9.534-1.897.922-2.958 1.13-.85-.904-2.06-1.47-3.366-1.47-2.546 0-4.615 2.069-4.615 4.614 0 .362.042.715.12 1.053-3.83-.191-7.228-2.03-9.501-4.817-.397.682-.624 1.476-.624 2.325 0 1.605.817 3.021 2.065 3.855-.76-.023-1.476-.233-2.102-.584v.057c0 2.237 1.591 4.105 3.701 4.527-.387.106-.795.162-1.216.162-.297 0-.586-.03-.867-.086.586 1.831 2.287 3.165 4.301 3.2-1.58 1.24-3.573 1.98-5.738 1.98-.373 0-.74-.022-1.102-.065 2.062 1.323 4.51 2.093 7.14 2.093 8.569 0 13.255-7.098 13.255-13.254 0-.2-.005-.402-.014-.602.91-.658 1.7-1.477 2.323-2.41z"/>
                    </svg>
                    <span class="hidden sm:inline">Twitter</span>
                </a>
            </div>

            <div class="px-4 py-6 space-y-4">
                @auth
                    <a href="{{ route('tweets.index') }}" class="flex items-center space-x-4 px-4 py-3 rounded-full hover:bg-gray-100 transition text-lg font-semibold @if(request()->routeIs('tweets.index')) text-blue-500 @endif">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a2 2 0 012 2v3a1 1 0 001 1h3a1 1 0 001-1v-1h2v1a1 1 0 001 1h3a1 1 0 001-1v-3a2 2 0 012-2v-6.586l.707.707a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                        <span>Home</span>
                    </a>

                    <a href="{{ route('profile.index') }}" class="flex items-center space-x-4 px-4 py-3 rounded-full hover:bg-gray-100 transition text-lg font-semibold @if(request()->routeIs('profile.*')) text-blue-500 @endif">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 11a3 3 0 110-6 3 3 0 010 6zM9 19a6 6 0 1012 0 6 6 0 01-12 0z"/>
                        </svg>
                        <span>Explore</span>
                    </a>

                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 px-4 py-3 rounded-full hover:bg-gray-100 transition text-lg font-semibold">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Profile</span>
                    </a>

                    <a href="{{ route('messages.inbox') }}" class="flex items-center space-x-4 px-4 py-3 rounded-full hover:bg-gray-100 transition text-lg font-semibold relative">
                        <div class="relative">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/>
                            </svg>
                            <span class="unread-badge absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                        </div>
                        <span>Messages</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-4 px-4 py-3 rounded-full hover:bg-gray-100 transition text-lg font-semibold text-red-500 hover:text-red-600">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>

                    <!-- Tweet Button -->
                    <a href="{{ route('tweets.create') }}" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-full transition text-center text-lg mt-4">
                        Tweet
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-full transition text-center">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-900 font-bold py-3 px-8 rounded-full transition text-center">
                        Register
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 w-full max-w-2xl md:border-r border-gray-200">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative sticky top-0 z-50" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative sticky top-0 z-50" role="alert">
                    <strong>Errors:</strong>
                    <ul class="list-disc pl-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Right Sidebar (Optional) -->
        <aside class="w-80 bg-white border-l border-gray-200 p-4 hidden lg:block">
            <div class="bg-gray-100 rounded-full px-4 py-3 mb-4">
                <input type="text" placeholder="Search Twitter..." class="w-full bg-transparent outline-none text-sm">
            </div>
            
            <!-- Trending section can be added here -->
            <div class="bg-gray-50 rounded-2xl p-4 space-y-4">
                <h2 class="text-lg md:text-xl font-bold text-gray-900">What's happening</h2>
                <div class="text-gray-600 text-sm">
                    <p>Follow users and tweets to see updates in your feed.</p>
                </div>
            </div>
        </aside>
    </div>

    <!-- Overlay for mobile menu -->
    <div id="menuOverlay" class="fixed inset-0 bg-black bg-opacity-50 md:hidden opacity-0 invisible transition-all duration-300 z-30"></div>

    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('menuOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('opacity-0');
            overlay.classList.toggle('invisible');
        });

        // Close menu when clicking overlay
        document.getElementById('menuOverlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.add('-translate-x-full');
            this.classList.add('opacity-0');
            this.classList.add('invisible');
        });

        // Close menu when clicking on a link
        document.querySelectorAll('#sidebar a, #sidebar button').forEach(item => {
            item.addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('menuOverlay');
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('opacity-0');
                    overlay.classList.add('invisible');
                }
            });
        });

        // Fetch unread message count
        async function updateUnreadCount() {
            try {
                const response = await fetch('/messages/unread/count');
                const data = await response.json();
                const badge = document.querySelector('.unread-badge');
                
                if (data.unread_count > 0) {
                    badge.textContent = data.unread_count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error fetching unread count:', error);
            }
        }

        // Update on page load and every 30 seconds
        document.addEventListener('DOMContentLoaded', function() {
            updateUnreadCount();
            setInterval(updateUnreadCount, 30000);
        });

        // All button handlers are now in public/js/buttons.js
    </script>
</body>
</html>
