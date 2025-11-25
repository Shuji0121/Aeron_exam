@extends('layouts.app')

@section('title', $user->name . ' - Messages - Twitter Clone')

@section('content')
    <!-- Conversation Header -->
    <div class="border-b border-gray-200 sticky top-0 bg-white bg-opacity-80 backdrop-blur z-10">
        <div class="px-3 md:px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-2 md:space-x-3">
                <a href="{{ route('messages.inbox') }}" class="text-gray-500 hover:bg-gray-100 rounded-full p-2 transition">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z"/>
                    </svg>
                </a>
                <div>
                    <h2 class="text-base md:text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-xs md:text-sm text-gray-500">@{{ Str::slug($user->name) }}</p>
                </div>
            </div>
            <a href="{{ route('profile.show', $user) }}" class="text-blue-500 hover:text-blue-600 px-3 py-2 rounded-full hover:bg-blue-50 transition text-xs md:text-sm font-semibold">
                View Profile
            </a>
        </div>
    </div>

    <!-- Messages Container -->
    <div class="h-[calc(100vh-200px)] flex flex-col overflow-hidden bg-gray-50">
        <!-- Messages List -->
        <div id="messagesContainer" class="flex-1 overflow-y-auto p-3 md:p-4 space-y-3 md:space-y-4">
            @forelse($messages as $message)
                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs md:max-w-md {{ $message->sender_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-white text-gray-900 border border-gray-200' }} rounded-lg px-3 md:px-4 py-2 md:py-3 shadow-sm">
                        <p class="text-sm md:text-base break-words">{{ $message->content }}</p>
                        <p class="text-xs {{ $message->sender_id === auth()->id() ? 'text-blue-100' : 'text-gray-500' }} mt-1">
                            {{ $message->created_at->format('h:i A') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="flex items-center justify-center h-full">
                    <p class="text-gray-500 text-center">No messages yet. Start the conversation!</p>
                </div>
            @endforelse
        </div>

        <!-- Message Input -->
        <div class="border-t border-gray-200 bg-white p-3 md:p-4">
            <form id="messageForm" class="flex gap-2">
                @csrf
                <input type="text" 
                       id="messageInput"
                       name="content" 
                       placeholder="Say something nice..."
                       maxlength="1000"
                       class="flex-1 px-4 py-2 md:py-3 border border-gray-300 rounded-full focus:ring-1 focus:ring-blue-500 focus:border-transparent outline-none text-sm md:text-base"
                       required>
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 md:px-6 py-2 md:py-3 rounded-full font-semibold transition text-sm md:text-base flex-shrink-0">
                    Send
                </button>
            </form>
            <p class="text-xs text-gray-500 mt-2 text-right">
                <span id="charCount">0</span>/1000
            </p>
        </div>
    </div>

    <script>
        const userId = {{ $user->id }};
        const currentUserId = {{ auth()->id() }};
        const messageForm = document.getElementById('messageForm');
        const messageInput = document.getElementById('messageInput');
        const messagesContainer = document.getElementById('messagesContainer');
        const charCount = document.getElementById('charCount');

        // Update character count
        messageInput.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Handle message form submission
        messageForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const content = messageInput.value.trim();
            if (!content) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            try {
                const response = await fetch(`/messages/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ content })
                });

                const data = await response.json();

                if (data.status === 'success') {
                    // Add message to UI
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'flex justify-end';
                    messageDiv.innerHTML = `
                        <div class="max-w-xs md:max-w-md bg-blue-500 text-white rounded-lg px-3 md:px-4 py-2 md:py-3 shadow-sm">
                            <p class="text-sm md:text-base break-words">${escapeHtml(content)}</p>
                            <p class="text-xs text-blue-100 mt-1">${data.data.created_at}</p>
                        </div>
                    `;
                    messagesContainer.appendChild(messageDiv);

                    // Clear input and scroll to bottom
                    messageInput.value = '';
                    charCount.textContent = '0';
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                }
            } catch (error) {
                console.error('Error sending message:', error);
                alert('Error sending message. Please try again.');
            }
        });

        // Auto-scroll to bottom on page load
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        // Helper function to escape HTML
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
    </script>
@endsection
