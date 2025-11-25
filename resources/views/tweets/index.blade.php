@extends('layouts.app')

@section('title', 'Home - Twitter Clone')

@section('content')
    <!-- Search Bar -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-90 backdrop-blur z-10 p-3 md:p-4">
        <form action="{{ route('tweets.search') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M15.5 1h-8C6.12 1 5 2.12 5 3.5v17C5 21.88 6.12 23 7.5 23h8c1.38 0 2.5-1.12 2.5-2.5v-17C18 2.12 16.88 1 15.5 1zm-4 21c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm3.5-10c-.83 0-1.5-.67-1.5-1.5S13.67 9 14.5 9 16 9.67 16 10.5 15.33 12 14.5 12z"/>
                </svg>
                <input type="text" name="q" placeholder="Search tweets..." 
                       class="w-full pl-10 pr-4 py-2 bg-gray-100 rounded-full hover:bg-gray-200 focus:bg-white focus:ring-1 focus:ring-blue-500 outline-none transition text-sm md:text-base"
                       value="{{ request('q') }}">
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-full font-semibold text-sm md:text-base transition">
                Search
            </button>
        </form>
    </div>

    <!-- Timeline Header -->
    <div class="border-b border-gray-200 sticky top-14 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-3 md:px-4 py-3">
            <h2 class="text-lg md:text-xl font-bold text-gray-900">{{ request('q') ? 'Search Results' : 'Home' }}</h2>
        </div>
    </div>

    @auth
        <!-- Compose Tweet Section -->
        <div class="border-b border-gray-200 p-3 md:p-4 hover:bg-gray-50 transition cursor-pointer">
            <div class="flex space-x-2 md:space-x-4">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 text-sm md:text-base">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <form action="{{ route('tweets.store') }}" method="POST" id="tweetForm" class="space-y-3 md:space-y-4">
                        @csrf
                        <textarea name="content" maxlength="280" rows="3"
                                  placeholder="What's happening?!"
                                  class="text-base md:text-xl text-gray-900 placeholder-gray-500 outline-none w-full resize-none"
                                  required></textarea>
                        <div class="flex justify-between items-center">
                            <span class="text-xs md:text-sm text-gray-600">0/280</span>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 md:py-2 px-4 md:px-6 rounded-full transition text-sm md:text-base">
                                Tweet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    @guest
        <!-- Login Prompt -->
        <div class="border-b border-gray-200 p-4 md:p-6 text-center">
            <p class="text-sm md:text-base text-gray-600 mb-4">Sign in to post tweets and interact with others</p>
            <div class="space-x-2 md:space-x-4 flex justify-center flex-wrap gap-2">
                <a href="{{ route('login') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 md:py-2 px-4 md:px-8 rounded-full transition text-sm md:text-base">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-900 font-bold py-1.5 md:py-2 px-4 md:px-8 rounded-full transition text-sm md:text-base">
                    Sign Up
                </a>
            </div>
        </div>
    @endguest

    <!-- Tweets Feed -->
    <div>
        @if($tweets->count() > 0)
            @foreach($tweets as $tweet)
                <div class="border-b border-gray-200 p-3 md:p-4 hover:bg-gray-50 transition cursor-pointer group">
                    <div class="flex space-x-2 md:space-x-3">
                        <!-- Avatar -->
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 text-sm md:text-base">
                            {{ substr($tweet->user->name, 0, 1) }}
                        </div>

                        <!-- Tweet Content -->
                        <div class="flex-1 min-w-0">
                            <!-- Header -->
                            <div class="flex items-center space-x-1 md:space-x-2 flex-wrap">
                                <a href="{{ route('profile.show', $tweet->user->id) }}" class="font-bold text-gray-900 hover:underline text-sm md:text-base">
                                    {{ $tweet->user->name }}
                                </a>
                                <span class="text-gray-500 text-xs md:text-sm">@{{ Str::slug($tweet->user->name) }}</span>
                                <span class="text-gray-500 text-xs md:text-sm">·</span>
                                <span class="text-gray-500 text-xs md:text-sm hover:underline">
                                    {{ $tweet->created_at->diffForHumans() }}
                                </span>
                                @if($tweet->isEdited())
                                    <span class="text-xs text-gray-500 italic">(edited)</span>
                                @endif
                            </div>

                            <!-- Tweet Text -->
                            <p class="text-gray-900 text-sm md:text-base mt-2 whitespace-pre-wrap break-words">{{ $tweet->content }}</p>

                            <!-- Tweet Actions -->
                            <div class="flex justify-between text-gray-500 mt-3 gap-2 md:gap-8 text-xs md:text-sm group-hover:text-blue-500 transition flex-wrap">
                                <!-- Reply/Comment -->
                                <button class="flex items-center space-x-1 md:space-x-2 p-1.5 md:p-2 -ml-1.5 md:-ml-2 hover:bg-blue-50 hover:text-blue-500 rounded-full transition transform hover:scale-110"
                                        title="Reply">
                                    <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20 1H4c-1.1 0-1.99.9-1.99 2L2 23l4-4h14c1.1 0 2-.9 2-2V3c0-1.1-.9-2-2-2zm-2 12h-8v2h8v-2zm0-2h-8c.55 0 1-.45 1-1s-.45-1-1-1h-8c-.55 0-1 .45-1 1s.45 1 1 1h8z"/>
                                    </svg>
                                    <span class="text-xs hidden sm:inline">0</span>
                                </button>

                                <!-- Retweet/Share -->
                                <button class="flex items-center space-x-1 md:space-x-2 p-1.5 md:p-2 -ml-1.5 md:-ml-2 hover:bg-green-50 hover:text-green-500 rounded-full transition transform hover:scale-110"
                                        title="Retweet">
                                    <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.83 9.97a4.985 4.985 0 00-6.66-1.3V3m0 18v-4.67a4.984 4.984 0 016.66-1.3"/>
                                    </svg>
                                    <span class="text-xs hidden sm:inline">0</span>
                                </button>

                                <!-- Like/Heart -->
                                @auth
                                    <button class="like-btn flex items-center space-x-1 md:space-x-2 p-1.5 md:p-2 -ml-1.5 md:-ml-2 hover:bg-red-50 hover:text-red-500 rounded-full transition transform hover:scale-110 @if($tweet->isLikedBy(auth()->user())) text-red-500 @endif" 
                                            data-tweet-id="{{ $tweet->id }}"
                                            title="Like">
                                        <svg class="w-3 h-3 md:w-4 md:h-4 @if($tweet->isLikedBy(auth()->user())) fill-red-500 @endif" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                        </svg>
                                        <span class="text-xs hidden sm:inline like-count">{{ $tweet->likes()->count() }}</span>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="flex items-center space-x-1 md:space-x-2 p-1.5 md:p-2 -ml-1.5 md:-ml-2 hover:bg-red-50 hover:text-red-500 rounded-full transition transform hover:scale-110"
                                       title="Like">
                                        <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                        </svg>
                                        <span class="text-xs hidden sm:inline">{{ $tweet->likes()->count() }}</span>
                                    </a>
                                @endauth

                                <!-- Share/Export -->
                                <button class="flex items-center space-x-1 md:space-x-2 p-1.5 md:p-2 -ml-1.5 md:-ml-2 hover:bg-blue-50 hover:text-blue-500 rounded-full transition transform hover:scale-110"
                                        title="Share">
                                    <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.6 11.48l1.63-4.27h-4.08l.45-1.34h5.92l-1.88 6.05h-.04c-.42 0-.8.37-.85.8 0 .05 0 .1.02.15l-2.85 9.02h-7.4l2.05-6.01c.05-.15.02-.32-.07-.45s-.25-.2-.42-.2h-.57l-2.36 7.41H2.4l2.85-9.02c.05-.15.02-.32-.07-.45s-.25-.2-.42-.2H4l2.85-9.02h7.05l-.45 1.34H5.96l-.45 1.34h4.08l-1.63 4.27h4.85l-.45 1.34H8.5l.45-1.34h4.27z"/>
                                    </svg>
                                    <span class="text-xs hidden sm:inline">Share</span>
                                </button>
                            </div>
                        </div>

                        <!-- More Options (Edit/Delete for owner) -->
                        @auth
                            @if(auth()->user()->id === $tweet->user_id)
                                <div class="text-gray-500 opacity-0 group-hover:opacity-100 transition">
                                    <div class="relative group/menu">
                                        <button class="p-2 hover:bg-blue-50 rounded-full transition">
                                            <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                                            </svg>
                                        </button>
                                        <div class="hidden group-hover/menu:block absolute right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 text-xs md:text-sm">
                                            <a href="{{ route('tweets.edit', $tweet->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 whitespace-nowrap">
                                                Edit
                                            </a>
                                            <form action="{{ route('tweets.destroy', $tweet->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 delete-btn">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="border-t border-gray-200 p-3 md:p-4">
                {{ $tweets->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23 3v10h-2V5h-4V3h6zm-6 14v2h4v-2h-4zm6 0v2h2v-2h-2zM3 5h4v2H3v-2zm0 8h10v2H3v-2zm0-4h10v2H3v-2zm6 10h4v2H9v-2z"/>
                </svg>
                <h3 class="text-lg md:text-2xl font-bold text-gray-900 mb-2">No tweets yet</h3>
                <p class="text-xs md:text-base text-gray-600">Be the first to post a tweet!</p>
            </div>
        @endif
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
