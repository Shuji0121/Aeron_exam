@extends('layouts.app')

@section('title', 'Compose Tweet - Twitter Clone')

@section('content')
    <!-- Header -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-3 md:px-4 py-3 flex items-center space-x-4">
            <a href="{{ route('tweets.index') }}" class="text-gray-500 hover:bg-gray-100 rounded-full p-2 transition">
                <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/>
                </svg>
            </a>
            <h2 class="text-lg md:text-xl font-bold">Compose Tweet</h2>
        </div>
    </div>

    <!-- Compose Form -->
    <div class="border-b border-gray-200">
        <div class="p-3 md:p-4">
            <form action="{{ route('tweets.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="flex space-x-2 md:space-x-4">
                    <!-- Avatar -->
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 text-sm md:text-base">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>

                    <!-- Input Area -->
                    <div class="flex-1">
                        <textarea 
                            name="content" 
                            maxlength="280" 
                            rows="6"
                            placeholder="What's happening?!"
                            autofocus
                            class="text-lg md:text-2xl text-gray-900 placeholder-gray-500 outline-none w-full resize-none @error('content') border border-red-500 @enderror"
                            required>{{ old('content') }}</textarea>

                        <!-- Character Counter -->
                        <div class="mt-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-2">
                            <span class="text-xs md:text-sm text-gray-600">0/280</span>
                            
                            <!-- Error Message -->
                            @error('content')
                                <span class="text-red-600 text-xs md:text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center pt-4 border-t border-gray-200 flex-wrap gap-2">
                    <div class="flex space-x-1 md:space-x-2">
                        <!-- Image Upload (optional feature) -->
                        <button type="button" class="text-blue-500 hover:bg-blue-50 rounded-full p-1.5 md:p-2 transition" title="Add image">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                            </svg>
                        </button>

                        <!-- Emoji Picker (optional feature) -->
                        <button type="button" class="text-blue-500 hover:bg-blue-50 rounded-full p-1.5 md:p-2 transition" title="Add emoji">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.99 5C6.47 5 2 9.48 2 15s4.47 10 9.99 10C17.52 25 22 20.52 22 15S17.52 5 11.99 5zM12 20c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                            </svg>
                        </button>

                        <!-- Schedule Tweet (optional feature) -->
                        <button type="button" class="text-blue-500 hover:bg-blue-50 rounded-full p-1.5 md:p-2 transition" title="Schedule tweet">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zm-6-7h-2v5h2v-5z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-1.5 md:py-2 px-4 md:px-8 rounded-full transition text-sm md:text-base"
                        id="submitBtn">
                        Tweet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview Section -->
    <div class="p-3 md:p-4 bg-gray-50">
        <h3 class="font-bold text-gray-900 mb-3 md:mb-4 text-sm md:text-base">Preview</h3>
        <div class="border border-gray-200 rounded-lg p-3 md:p-4 bg-white">
            <div class="flex space-x-2 md:space-x-3">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 text-sm md:text-base">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-2 flex-wrap">
                        <span class="font-bold text-gray-900 text-sm md:text-base">{{ auth()->user()->name }}</span>
                        <span class="text-gray-500 text-xs md:text-sm">@{{ Str::slug(auth()->user()->name) }}</span>
                    </div>
                    <p id="previewText" class="text-gray-900 text-sm md:text-base mt-2 whitespace-pre-wrap break-words">Your tweet will appear here...</p>
                    <div class="flex justify-between text-gray-500 mt-3 text-xs md:text-sm">
                        <span>💬 0</span>
                        <span>🔄 0</span>
                        <span>❤️ 0</span>
                        <span>📤</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.querySelector('textarea[name="content"]');
            const counter = document.querySelector('.text-xs.md\\:text-sm.text-gray-600');
            const previewText = document.getElementById('previewText');
            const submitBtn = document.getElementById('submitBtn');

            if (!textarea) return;

            textarea.addEventListener('input', function() {
                const length = this.value.length;
                if (counter) {
                    counter.textContent = `${length}/280`;

                    // Update preview
                    if (previewText) {
                        previewText.textContent = this.value || 'Your tweet will appear here...';
                    }

                    // Update button state
                    if (submitBtn) {
                        submitBtn.disabled = length === 0 || length > 280;
                    }

                    // Change counter color
                    if (length > 280) {
                        counter.classList.add('text-red-500');
                        counter.classList.remove('text-yellow-500');
                    } else if (length > 240) {
                        counter.classList.add('text-yellow-500');
                        counter.classList.remove('text-red-500');
                    } else {
                        counter.classList.remove('text-red-500', 'text-yellow-500');
                    }
                }
            });

            // Focus on textarea
            textarea.focus();

            // Add optional button handlers
            document.querySelectorAll('button[title="Add image"], button[title="Add emoji"], button[title="Schedule tweet"]').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const feature = this.title.toLowerCase();
                    console.log(feature + ' feature clicked');
                    // Placeholder for future features
                });
            });
        });
    </script>
@endsection
