@extends('layouts.app')

@section('title', $user->name . ' - Profile - Twitter Clone')

@section('content')
    <!-- Profile Header -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-3 md:px-4 py-3 flex items-center space-x-3 md:space-x-4">
            <a href="{{ route('tweets.index') }}" class="text-gray-500 hover:bg-gray-100 rounded-full p-2 transition">
                <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h2 class="text-base md:text-xl font-bold truncate">{{ $user->name }}</h2>
                <p class="text-xs md:text-sm text-gray-500">{{ $tweetCount }} Tweets</p>
            </div>
        </div>
    </div>

    <!-- Profile Banner and Info -->
    <div class="border-b border-gray-200">
        <!-- Banner -->
        <div class="w-full h-32 md:h-48 bg-gradient-to-r from-blue-500 to-blue-600"></div>

        <!-- Profile Content -->
        <div class="px-3 md:px-4 pb-4">
            <!-- Avatar and Follow Button -->
            <div class="flex justify-between items-start -mt-12 md:-mt-16 mb-3 md:mb-4">
                <div class="w-20 h-20 md:w-32 md:h-32 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-2xl md:text-4xl border-4 border-white flex-shrink-0">
                    {{ substr($user->name, 0, 1) }}
                </div>

                <!-- Follow/Edit/Message Buttons -->
                @auth
                    @if(auth()->user()->id === $user->id)
                        <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 md:py-2 px-4 md:px-6 rounded-full transition text-sm md:text-base hover:scale-105 transform">
                            Edit Profile
                        </button>
                    @else
                        <div class="flex gap-2">
                            <button class="follow-btn {{ auth()->user()->isFollowing($user) ? 'bg-gray-300 hover:bg-gray-400' : 'bg-blue-500 hover:bg-blue-600' }} text-white font-bold py-1.5 md:py-2 px-4 md:px-6 rounded-full transition text-sm md:text-base hover:scale-105 transform" data-user-id="{{ $user->id }}">
                                {{ auth()->user()->isFollowing($user) ? 'Following' : 'Follow' }}
                            </button>
                            <a href="{{ route('messages.show', $user->id) }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1.5 md:py-2 px-4 md:px-6 rounded-full transition text-sm md:text-base hover:scale-105 transform">
                                Message
                            </a>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 md:py-2 px-4 md:px-6 rounded-full transition text-sm md:text-base hover:scale-105 transform">
                        Follow
                    </a>
                @endauth
            </div>

            <!-- User Info -->
            <div class="min-w-0">
                <h1 class="text-xl md:text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="text-gray-500 text-sm md:text-base">@{{ Str::slug($user->name) }}</p>

                <div class="flex flex-col md:flex-row md:items-center text-gray-500 text-xs md:text-sm mt-2 md:mt-3 space-y-1 md:space-y-0 md:space-x-4">
                    <span class="truncate">📧 {{ $user->email }}</span>
                    <span>📅 Joined {{ $user->created_at->format('M Y') }}</span>
                </div>

                <!-- Stats -->
                <div class="flex space-x-4 md:space-x-8 mt-3 md:mt-4 text-gray-500 flex-wrap gap-y-2">
                    <div>
                        <span class="font-bold text-gray-900 text-sm md:text-base">{{ $tweetCount }}</span>
                        <p class="text-xs md:text-sm">Tweets</p>
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 text-sm md:text-base">{{ $userLikes }}</span>
                        <p class="text-xs md:text-sm">Likes Given</p>
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 text-sm md:text-base">{{ $likesReceived }}</span>
                        <p class="text-xs md:text-sm">Likes Received</p>
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 text-sm md:text-base">{{ $followersCount }}</span>
                        <p class="text-xs md:text-sm">Followers</p>
                    </div>
                    <div>
                        <span class="font-bold text-gray-900 text-sm md:text-base">{{ $followingCount }}</span>
                        <p class="text-xs md:text-sm">Following</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tweets Tab -->
    <div class="border-b border-gray-200">
        <div class="px-3 md:px-4 py-3">
            <h3 class="font-bold text-gray-900 text-sm md:text-base">Tweets & Replies</h3>
        </div>
    </div>

    <!-- User's Tweets -->
    <div>
        @if($tweets->count() > 0)
            @foreach($tweets as $tweet)
                <div class="border-b border-gray-200 p-3 md:p-4 hover:bg-gray-50 transition cursor-pointer group">
                    <div class="flex space-x-2 md:space-x-3">
                        <!-- Avatar -->
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 text-sm md:text-base">
                            {{ substr($user->name, 0, 1) }}
                        </div>

                        <!-- Tweet Content -->
                        <div class="flex-1 min-w-0">
                            <!-- Header -->
                            <div class="flex items-center space-x-1 md:space-x-2 flex-wrap">
                                <span class="font-bold text-gray-900 text-sm md:text-base">{{ $user->name }}</span>
                                <span class="text-gray-500 text-xs md:text-sm">@{{ Str::slug($user->name) }}</span>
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

                                <!-- Retweet -->
                                <button class="flex items-center space-x-1 md:space-x-2 p-1.5 md:p-2 -ml-1.5 md:-ml-2 hover:bg-green-50 hover:text-green-500 rounded-full transition transform hover:scale-110"
                                        title="Retweet">
                                    <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.83 9.97a4.985 4.985 0 00-6.66-1.3V3m0 18v-4.67a4.984 4.984 0 016.66-1.3"/>
                                    </svg>
                                    <span class="text-xs hidden sm:inline">0</span>
                                </button>

                                <!-- Like -->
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

                                <!-- Share -->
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
                                        <button class="p-1.5 md:p-2 hover:bg-blue-50 rounded-full transition">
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
                <h3 class="text-lg md:text-2xl font-bold text-gray-900 mb-2">No tweets</h3>
                <p class="text-xs md:text-base text-gray-600">This user hasn't posted any tweets yet.</p>
            </div>
        @endif
    </div>

@endsection
