@extends('layouts.app')

@section('title', 'Messages - Twitter Clone')

@section('content')
    <!-- Messages Header -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-3 md:px-4 py-3">
            <h2 class="text-lg md:text-xl font-bold text-gray-900">Messages</h2>
        </div>
    </div>

    @if($conversations->count() > 0)
        <!-- Conversations List -->
        <div class="divide-y divide-gray-200">
            @foreach($conversations as $conversation)
                @php
                    $otherUser = $conversation->sender_id === auth()->id() ? $conversation->recipient : $conversation->sender;
                    $unreadCount = Message::where('sender_id', $otherUser->id)
                        ->where('recipient_id', auth()->id())
                        ->whereNull('read_at')
                        ->count();
                @endphp
                <div class="flex items-center p-3 md:p-4 hover:bg-gray-50 transition group border-b border-gray-100 last:border-b-0">
                    <!-- Avatar & Message -->
                    <a href="{{ route('messages.show', $otherUser) }}" class="flex items-center flex-1 min-w-0">
                        <!-- Avatar -->
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 text-sm md:text-base">
                            {{ substr($otherUser->name, 0, 1) }}
                        </div>

                        <!-- Conversation Info -->
                        <div class="flex-1 min-w-0 ml-3 md:ml-4">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-semibold text-gray-900 text-sm md:text-base truncate group-hover:text-blue-500 transition">{{ $otherUser->name }}</h3>
                                <span class="text-xs md:text-sm text-gray-500 flex-shrink-0">{{ $conversation->created_at->format('M d') }}</span>
                            </div>
                        <p class="text-sm md:text-base text-gray-600 truncate {{ $unreadCount > 0 ? 'font-semibold' : '' }}">
                            {{ $conversation->sender_id === auth()->id() ? 'You: ' : '' }}{{ Str::limit($conversation->content, 50) }}
                        </p>
                        @if($unreadCount > 0)
                            <span class="inline-block mt-1 bg-blue-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                {{ $unreadCount }} new
                            </span>
                        @endif
                    </div>
                    </a>

                    <!-- Visit Profile Button -->
                    <a href="{{ route('profile.show', $otherUser) }}" class="ml-2 px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-full text-xs md:text-sm font-semibold transition flex-shrink-0">
                        Visit
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
            </svg>
            <h3 class="text-lg md:text-2xl font-bold text-gray-900 mb-2">No Messages</h3>
            <p class="text-xs md:text-base text-gray-600">Start a conversation by visiting someone's profile</p>
        </div>
    @endif
@endsection
