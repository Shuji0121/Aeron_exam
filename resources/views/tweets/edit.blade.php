@extends('layouts.app')

@section('title', 'Edit Tweet - Twitter Clone')

@section('content')
    <!-- Header -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-4 py-3 flex items-center space-x-4">
            <a href="{{ route('tweets.index') }}" class="text-gray-500 hover:bg-gray-100 rounded-full p-2 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/>
                </svg>
            </a>
            <h2 class="text-xl font-bold">Edit Tweet</h2>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="border-b border-gray-200">
        <div class="p-4">
            <form action="{{ route('tweets.update', $tweet->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="flex space-x-4">
                    <!-- Avatar -->
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>

                    <!-- Input Area -->
                    <div class="flex-1">
                        <textarea 
                            name="content" 
                            maxlength="280" 
                            rows="8"
                            placeholder="What's happening?!"
                            autofocus
                            class="text-2xl text-gray-900 placeholder-gray-500 outline-none w-full resize-none @error('content') border border-red-500 @enderror"
                            required>{{ old('content', $tweet->content) }}</textarea>

                        <!-- Character Counter -->
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-sm text-gray-600">{{ strlen($tweet->content) }}/280</span>
                            
                            <!-- Error Message -->
                            @error('content')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Edit Info -->
                        @if($tweet->isEdited())
                            <p class="text-xs text-gray-500 mt-2 italic">
                                Last edited: {{ $tweet->edited_at->diffForHumans() }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        Originally posted: {{ $tweet->created_at->format('M d, Y \a\t h:i A') }}
                    </div>

                    <!-- Submit Button -->
                    <div class="space-x-2">
                        <a href="{{ route('tweets.index') }}" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-900 font-bold py-2 px-6 rounded-full transition">
                            Cancel
                        </a>
                        <button 
                            type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-2 px-8 rounded-full transition text-lg"
                            id="submitBtn">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Original Tweet Display -->
    <div class="p-4 bg-gray-50">
        <h3 class="font-bold text-gray-900 mb-4">Original Tweet</h3>
        <div class="border border-gray-200 rounded-lg p-4 bg-white">
            <div class="flex space-x-3">
                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2">
                        <span class="font-bold text-gray-900">{{ auth()->user()->name }}</span>
                        <span class="text-gray-500">@{{ Str::slug(auth()->user()->name) }}</span>
                        <span class="text-gray-500">·</span>
                        <span class="text-gray-500 text-sm">{{ $tweet->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-900 mt-2 whitespace-pre-wrap">{{ $tweet->content }}</p>
                    <div class="flex justify-between text-gray-500 mt-3 text-sm">
                        <span>💬 0</span>
                        <span>🔄 0</span>
                        <span>❤️ {{ $tweet->likes()->count() }}</span>
                        <span>📤</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Preview -->
    <div class="p-4 bg-gray-50">
        <h3 class="font-bold text-gray-900 mb-4">Live Preview</h3>
        <div class="border border-gray-200 rounded-lg p-4 bg-white">
            <div class="flex space-x-3">
                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2">
                        <span class="font-bold text-gray-900">{{ auth()->user()->name }}</span>
                        <span class="text-gray-500">@{{ Str::slug(auth()->user()->name) }}</span>
                    </div>
                    <p id="previewText" class="text-gray-900 mt-2 whitespace-pre-wrap">{{ $tweet->content }}</p>
                    <p class="text-xs text-gray-500 mt-2 italic">(edited)</p>
                    <div class="flex justify-between text-gray-500 mt-3 text-sm">
                        <span>💬 0</span>
                        <span>🔄 0</span>
                        <span>❤️ {{ $tweet->likes()->count() }}</span>
                        <span>📤</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.querySelector('textarea[name="content"]');
            const counter = document.querySelector('.text-sm.text-gray-600');
            const previewText = document.getElementById('previewText');
            const submitBtn = document.getElementById('submitBtn');

            textarea.addEventListener('input', function() {
                const length = this.value.length;
                counter.textContent = `${length}/280`;

                // Update preview
                previewText.textContent = this.value || '{{ $tweet->content }}';

                // Update button state
                submitBtn.disabled = length === 0 || length > 280;

                // Change counter color
                if (length > 280) {
                    counter.classList.add('text-red-500');
                } else if (length > 240) {
                    counter.classList.add('text-yellow-500');
                    counter.classList.remove('text-red-500');
                } else {
                    counter.classList.remove('text-red-500', 'text-yellow-500');
                }
            });

            // Focus on textarea
            textarea.focus();
        });
    </script>
@endsection
