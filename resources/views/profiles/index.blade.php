@extends('layouts.app')

@section('title', 'Explore Users - Twitter Clone')

@section('content')
    <!-- Header -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-4 py-3">
            <h2 class="text-xl font-bold">Explore</h2>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="border-b border-gray-200 p-4">
        <form action="{{ route('tweets.search') }}" method="GET" class="flex">
            <div class="flex-1 bg-gray-100 rounded-full px-4 py-2 flex items-center">
                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M15.5 1h-8C6.12 1 5 2.12 5 3.5v17C5 21.88 6.12 23 7.5 23h8c1.38 0 2.5-1.12 2.5-2.5v-17C18 2.12 16.88 1 15.5 1zm-4 21c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm4.5-4H7V4h9v14z"/>
                </svg>
                <input type="text" name="q" placeholder="Search users or tweets..." 
                       class="flex-1 bg-transparent outline-none ml-2 w-full"
                       value="{{ request('q') }}">
            </div>
            <button type="submit" class="ml-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-full transition">
                Search
            </button>
        </form>
    </div>

    <!-- Users Grid -->
    <div>
        @if($users->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
                @foreach($users as $user)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition cursor-pointer">
                        <div class="flex items-start space-x-4">
                            <!-- Avatar -->
                            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-2xl flex-shrink-0">
                                {{ substr($user->name, 0, 1) }}
                            </div>

                            <!-- User Info -->
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('profile.show', $user->id) }}" class="font-bold text-gray-900 hover:underline text-lg">
                                    {{ $user->name }}
                                </a>
                                <p class="text-gray-500 text-sm">@{{ Str::slug($user->name) }}</p>
                                <p class="text-gray-600 text-sm mt-2">
                                    {{ $user->tweets_count }} Tweets · {{ $user->likes_count }} Likes
                                </p>
                                <p class="text-gray-500 text-xs mt-2">
                                    Joined {{ $user->created_at->format('M Y') }}
                                </p>
                            </div>

                            <!-- Follow & Message Buttons -->
                            @auth
                                @if(auth()->user()->id !== $user->id)
                                    <div class="flex gap-2 flex-col flex-shrink-0">
                                        <button class="follow-btn-explore bg-blue-500 hover:bg-blue-600 text-white font-bold py-1.5 px-3 rounded-full transition text-sm" 
                                                data-user-id="{{ $user->id }}">
                                            {{ auth()->user()->isFollowing($user) ? 'Following' : 'Follow' }}
                                        </button>
                                        <a href="{{ route('messages.show', $user->id) }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1.5 px-3 rounded-full transition text-sm text-center">
                                            Message
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="flex gap-2 flex-col flex-shrink-0">
                                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1 px-4 rounded-full transition flex-shrink-0">
                                        Follow
                                    </a>
                                </div>
                            @endauth
                        </div>

                        <!-- Bio/Description -->
                        <p class="text-gray-700 text-sm mt-3 line-clamp-2">
                            Joined {{ $user->created_at->format('M d, Y') }} · {{ $user->email }}
                        </p>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-200 p-4">
                {{ $users->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 11a3 3 0 110-6 3 3 0 010 6zm0 0v3a9 9 0 0118 0v-3m-9-16a9 9 0 100 18 9 9 0 000-18z"/>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">No users found</h3>
                <p class="text-gray-600">Try searching for a specific user.</p>
            </div>
        @endif
    </div>
@endsection
