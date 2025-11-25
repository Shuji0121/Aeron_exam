<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Twitter Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <div class="flex flex-col md:flex-row min-h-screen">
        <!-- Left side - Branding -->
        <div class="hidden md:flex md:w-1/2 bg-blue-500 items-center justify-center p-6 md:p-12">
            <div class="text-white text-center md:text-left">
                <svg class="w-20 h-20 md:w-32 md:h-32 mb-6 md:mb-8 mx-auto md:mx-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.643 4.937c-.835.37-1.732.62-2.675.733.962-.576 1.7-1.49 2.048-2.578-.9.534-1.897.922-2.958 1.13-.85-.904-2.06-1.47-3.366-1.47-2.546 0-4.615 2.069-4.615 4.614 0 .362.042.715.12 1.053-3.83-.191-7.228-2.03-9.501-4.817-.397.682-.624 1.476-.624 2.325 0 1.605.817 3.021 2.065 3.855-.76-.023-1.476-.233-2.102-.584v.057c0 2.237 1.591 4.105 3.701 4.527-.387.106-.795.162-1.216.162-.297 0-.586-.03-.867-.086.586 1.831 2.287 3.165 4.301 3.2-1.58 1.24-3.573 1.98-5.738 1.98-.373 0-.74-.022-1.102-.065 2.062 1.323 4.51 2.093 7.14 2.093 8.569 0 13.255-7.098 13.255-13.254 0-.2-.005-.402-.014-.602.91-.658 1.7-1.477 2.323-2.41z"/>
                </svg>
                <h1 class="text-3xl md:text-5xl font-bold mb-3 md:mb-4">Happening now</h1>
                <p class="text-lg md:text-xl">Join Twitter Clone today.</p>
            </div>
        </div>

        <!-- Right side - Registration Form -->
        <div class="w-full md:w-1/2 flex items-center justify-center p-4 md:p-8">
            <div class="w-full max-w-md">
                <div class="mb-6 md:mb-8">
                    <svg class="w-10 h-10 md:w-12 md:h-12 text-blue-500 md:hidden mx-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.643 4.937c-.835.37-1.732.62-2.675.733.962-.576 1.7-1.49 2.048-2.578-.9.534-1.897.922-2.958 1.13-.85-.904-2.06-1.47-3.366-1.47-2.546 0-4.615 2.069-4.615 4.614 0 .362.042.715.12 1.053-3.83-.191-7.228-2.03-9.501-4.817-.397.682-.624 1.476-.624 2.325 0 1.605.817 3.021 2.065 3.855-.76-.023-1.476-.233-2.102-.584v.057c0 2.237 1.591 4.105 3.701 4.527-.387.106-.795.162-1.216.162-.297 0-.586-.03-.867-.086.586 1.831 2.287 3.165 4.301 3.2-1.58 1.24-3.573 1.98-5.738 1.98-.373 0-.74-.022-1.102-.065 2.062 1.323 4.51 2.093 7.14 2.093 8.569 0 13.255-7.098 13.255-13.254 0-.2-.005-.402-.014-.602.91-.658 1.7-1.477 2.323-2.41z"/>
                    </svg>
                </div>

                <h2 class="text-2xl md:text-4xl font-bold mb-6 md:mb-8">Create your account</h2>

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-base md:text-lg font-semibold mb-2">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required 
                               class="w-full px-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="Your name">
                    </div>

                    <div>
                        <label for="email" class="block text-base md:text-lg font-semibold mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                               class="w-full px-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="your@email.com">
                    </div>

                    <div>
                        <label for="password" class="block text-base md:text-lg font-semibold mb-2">Password</label>
                        <input type="password" id="password" name="password" required 
                               class="w-full px-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="Enter a strong password (min 8 characters)">
                        <p class="text-xs md:text-sm text-gray-600 mt-1">Must be at least 8 characters</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-base md:text-lg font-semibold mb-2">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required 
                               class="w-full px-4 py-2 md:py-3 text-sm md:text-base border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="Confirm your password">
                    </div>

                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 md:py-3 px-4 rounded-full transition text-base md:text-lg">
                        Create Account
                    </button>
                </form>

                <div class="mt-6 md:mt-8 text-center">
                    <p class="text-sm md:text-base text-gray-600">Already have an account? 
                        <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-600 font-semibold">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
