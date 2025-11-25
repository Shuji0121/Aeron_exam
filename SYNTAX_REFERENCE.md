# 📚 Twitter Clone - Complete Syntax & Function Reference

## 🎯 Quick Reference Guide

This document contains all the syntax and functions implemented in the Twitter Clone application.

---

## 🗂️ Models & Relationships

### User Model
```php
// File: app/Models/User.php

class User extends Authenticatable {
    // Relationships
    public function tweets(): HasMany { }      // One user has many tweets
    public function likes(): HasMany { }       // One user has many likes
    public function likedTweets(): BelongsToMany { }  // Many tweets liked
    
    // Methods
    public function getTweetCountAttribute(): int
    public function getTotalLikesReceivedAttribute(): int
    public function getProfileUrlAttribute(): string
}
```

### Tweet Model
```php
// File: app/Models/Tweet.php

class Tweet extends Model {
    // Relationships
    public function user(): BelongsTo { }      // Tweet belongs to user
    public function likes(): HasMany { }       // Tweet has many likes
    public function likedBy(): BelongsToMany { }  // Users who liked
    
    // Methods
    public function getLikeCountAttribute(): int
    public function isLikedBy(User $user): bool
    public function isEdited(): bool
    public function isValidContent(): bool
    public function getCharacterCountAttribute(): int
    public function getEditRouteAttribute(): string
    public function getDeleteRouteAttribute(): string
    public function getFormattedTimeAttribute(): string
}
```

### Like Model
```php
// File: app/Models/Like.php

class Like extends Model {
    // Relationships
    public function user(): BelongsTo { }
    public function tweet(): BelongsTo { }
    
    // Scopes
    public function scopeByUser($query, User $user)
    public function scopeOnTweet($query, Tweet $tweet)
    public function scopeByUserAndTweet($query, User $user, Tweet $tweet)
}
```

---

## 🎮 Controllers & Methods

### TweetController
```php
// File: app/Http/Controllers/TweetController.php

class TweetController {
    // Get all tweets (paginated)
    public function index()
    
    // Show create form
    public function create()
    
    // Store new tweet
    public function store(Request $request)
    
    // Show single tweet
    public function show(Tweet $tweet)
    
    // Show edit form
    public function edit(Tweet $tweet)
    
    // Update tweet
    public function update(Request $request, Tweet $tweet)
    
    // Delete tweet
    public function destroy(Tweet $tweet)
    
    // Search tweets and users
    public function search(Request $request)
}
```

**Key Methods:**
```php
// Validation
$validated = $request->validate([
    'content' => 'required|string|max:280|min:1',
]);

// Create tweet
$tweet = auth()->user()->tweets()->create($validated);

// Update with edited marker
$tweet->update([
    'content' => $validated['content'],
    'edited_at' => now(),
]);

// Delete with cascade
$tweet->likes()->delete();
$tweet->delete();

// Eager loading
Tweet::with('user', 'likes')->orderBy('created_at', 'desc')->paginate(15);
```

### LikeController
```php
// File: app/Http/Controllers/LikeController.php

class LikeController {
    // Toggle like/unlike
    public function store(Request $request, Tweet $tweet)
    
    // Get like count
    public function count(Tweet $tweet)
    
    // Get users who liked
    public function getLikedUsers(Tweet $tweet)
    
    // Check if user liked
    public function checkLike(Tweet $tweet)
}
```

**Key Methods:**
```php
// Find or create like
$like = Like::where('user_id', $user->id)
    ->where('tweet_id', $tweet->id)
    ->first();

if ($like) {
    $like->delete();  // Unlike
} else {
    Like::create(['user_id' => $user->id, 'tweet_id' => $tweet->id]);  // Like
}

// Return JSON
return response()->json([
    'status' => 'success',
    'action' => $action,
    'like_count' => $tweet->likes()->count(),
    'is_liked' => $tweet->isLikedBy($user),
]);
```

### ProfileController
```php
// File: app/Http/Controllers/ProfileController.php

class ProfileController {
    // Show user profile
    public function show(User $user)
    
    // Show current user's profile
    public function dashboard()
    
    // Get profile data (JSON)
    public function getProfileData(User $user)
    
    // Browse all users
    public function index()
    
    // Get user activity
    public function activity(User $user)
}
```

**Key Methods:**
```php
// Get user's tweets with pagination
$tweets = $user->tweets()
    ->with('user', 'likes')
    ->orderBy('created_at', 'desc')
    ->paginate(10);

// Calculate statistics
$tweetCount = $user->tweets()->count();
$likesReceived = Like::whereIn('tweet_id', $user->tweets()->pluck('id'))->count();
$userLikes = $user->likes()->count();
```

---

## 🛣️ Routes

### Web Routes
```php
// File: routes/web.php

// Home redirect
Route::get('/', function () {
    return redirect()->route('tweets.index');
});

// Tweet resource routes
Route::resource('tweets', TweetController::class);
Route::get('/tweets/search', [TweetController::class, 'search'])->name('tweets.search');

// Like routes
Route::post('/tweets/{tweet}/like', [LikeController::class, 'store'])
    ->name('tweets.like')->middleware('auth');

// Profile routes
Route::get('/profiles', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', function () { return view('auth.register'); });
    Route::post('/register', function (Request $request) { /* ... */ });
    Route::get('/login', function () { return view('auth.login'); });
    Route::post('/login', function (Request $request) { /* ... */ });
});
```

---

## 🎨 Blade Templates

### Main Layout
```blade
{{-- File: resources/views/layouts/app.blade.php --}}

@extends('layouts.app')
@section('title', 'Page Title')
@section('content')
    <!-- Content here -->
@endsection
```

### Authentication
```blade
{{-- Login Form --}}
<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <input type="email" name="email" required class="form-input">
    <input type="password" name="password" required class="form-input">
    <button type="submit">Sign in</button>
</form>

{{-- Registration Form --}}
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <input type="text" name="name" required class="form-input">
    <input type="email" name="email" required class="form-input">
    <input type="password" name="password" required class="form-input">
    <input type="password" name="password_confirmation" required class="form-input">
    <button type="submit">Create Account</button>
</form>
```

### Tweet Display
```blade
{{-- Display Tweet --}}
<div class="tweet-card">
    <div class="flex space-x-3">
        <div class="avatar">{{ substr($tweet->user->name, 0, 1) }}</div>
        <div>
            <div class="font-bold">{{ $tweet->user->name }}</div>
            <p class="text-gray-900">{{ $tweet->content }}</p>
            <div class="flex space-x-4 mt-3">
                <button class="like-btn" data-tweet-id="{{ $tweet->id }}">
                    <svg><!-- heart icon --></svg>
                    <span class="like-count">{{ $tweet->likes()->count() }}</span>
                </button>
            </div>
        </div>
    </div>
</div>
```

### Character Counter
```blade
<textarea name="content" maxlength="280" class="form-control" required></textarea>
<span class="text-sm text-gray-600">0/280</span>
```

---

## 💻 JavaScript Functions

### Character Counter
```javascript
function initCharacterCounter() {
    const textareas = document.querySelectorAll('textarea[maxlength="280"]');
    
    textareas.forEach(textarea => {
        const updateCounter = () => {
            const count = textarea.value.length;
            const counter = textarea.parentElement.querySelector('.char-counter');
            counter.textContent = `${count}/280`;
            
            if (count > 280) counter.classList.add('text-red-500');
            else if (count > 240) counter.classList.add('text-yellow-500');
        };
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });
}
```

### Like Button Handler
```javascript
function initLikeButtons() {
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            
            const tweetId = this.dataset.tweetId;
            const response = await fetch(`/tweets/${tweetId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            });
            
            const data = await response.json();
            
            if (data.status === 'success') {
                this.querySelector('.like-count').textContent = data.like_count;
                const icon = this.querySelector('svg');
                
                if (data.is_liked) {
                    icon.classList.add('fill-red-500');
                    this.classList.add('text-red-500');
                } else {
                    icon.classList.remove('fill-red-500');
                    this.classList.remove('text-red-500');
                }
            }
        });
    });
}
```

### Delete Confirmation
```javascript
function initDeleteConfirmation() {
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure?')) {
                e.preventDefault();
            }
        });
    });
}
```

### API Helper
```javascript
const api = {
    async get(url) {
        return fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });
    },
    
    async post(url, data = {}) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify(data)
        });
    }
};
```

---

## 📊 Database Queries

### Get All Tweets
```php
$tweets = Tweet::with('user', 'likes')
    ->orderBy('created_at', 'desc')
    ->paginate(15);
```

### Check if User Liked Tweet
```php
$liked = $tweet->isLikedBy(auth()->user());
// OR
$liked = Like::where('user_id', auth()->id())
    ->where('tweet_id', $tweet->id)
    ->exists();
```

### Get User's Tweets
```php
$tweets = $user->tweets()
    ->with('likes')
    ->orderBy('created_at', 'desc')
    ->paginate(10);
```

### Get Like Count
```php
$count = $tweet->likes()->count();
```

### Get Users Who Liked Tweet
```php
$users = $tweet->likedBy()
    ->select('users.id', 'users.name', 'users.email')
    ->get();
```

### Calculate User Stats
```php
$tweetCount = $user->tweets()->count();
$likesReceived = Like::whereIn('tweet_id', $user->tweets()->pluck('id'))->count();
$userLikes = $user->likes()->count();
```

---

## 🔐 Authorization

### Policy Definition
```php
// File: app/Policies/TweetPolicy.php

class TweetPolicy {
    public function update(User $user, Tweet $tweet): bool {
        return $user->id === $tweet->user_id;
    }
    
    public function delete(User $user, Tweet $tweet): bool {
        return $user->id === $tweet->user_id;
    }
}
```

### Using Authorization
```php
$this->authorize('update', $tweet);
$this->authorize('delete', $tweet);

// In blade
@can('update', $tweet)
    <a href="{{ route('tweets.edit', $tweet->id) }}">Edit</a>
@endcan
```

---

## 🎨 CSS Classes

### Tailwind Utilities
```css
/* Layout */
.flex, .grid, .block, .inline-block
.space-x-4, .space-y-4, .gap-4
.px-4, .py-3, .p-4

/* Colors */
.text-blue-500, .bg-blue-500
.text-red-500, .text-gray-500
.hover:bg-gray-100, .hover:text-blue-600

/* Typography */
.text-xl, .text-2xl, .text-lg
.font-bold, .font-semibold

/* Borders & Shadows */
.border, .border-gray-200
.rounded-full, .rounded-lg
.shadow-lg

/* Responsive */
.hidden, .md:block, .lg:flex

/* Interactive */
.hover:, .focus:, .active:
.transition, .transition-all
.disabled:opacity-50
```

### Custom Classes
```css
.btn-primary { @apply bg-blue-500 text-white hover:bg-blue-600; }
.avatar { @apply w-12 h-12 rounded-full flex items-center justify-center; }
.card { @apply bg-white border border-gray-200 rounded-lg p-4; }
.badge { @apply inline-block px-3 py-1 rounded-full text-sm font-semibold; }
```

---

## 🔌 HTTP Methods & Status Codes

```php
// GET - Retrieve data
GET /tweets                    // 200 OK

// POST - Create data
POST /tweets                   // 201 Created
POST /tweets/{id}/like         // 200 OK

// PUT/PATCH - Update data
PUT /tweets/{id}               // 200 OK

// DELETE - Remove data
DELETE /tweets/{id}            // 200 OK or 204 No Content

// Error Responses
400 Bad Request                // Invalid input
401 Unauthorized               // Not authenticated
403 Forbidden                  // Not authorized
404 Not Found                  // Resource doesn't exist
500 Internal Server Error      // Server error
```

---

## 📝 Validation Rules

```php
// Tweet Content
'content' => 'required|string|max:280|min:1'

// User Email
'email' => 'required|string|email|max:255|unique:users'

// Password
'password' => 'required|string|min:8|confirmed'

// Name
'name' => 'required|string|max:255'
```

---

## 🔄 Common Patterns

### Create with Relationships
```php
$tweet = auth()->user()->tweets()->create([
    'content' => 'Tweet content',
]);
```

### Update with Timestamps
```php
$tweet->update([
    'content' => 'Updated content',
    'edited_at' => now(),
]);
```

### Delete with Cascade
```php
$tweet->likes()->delete();
$tweet->delete();
```

### Query with Conditions
```php
$tweets = Tweet::where('user_id', $user->id)
    ->where('content', 'like', '%search%')
    ->orderBy('created_at', 'desc')
    ->get();
```

### Count Aggregations
```php
$count = $user->tweets()->count();
$count = Like::where('tweet_id', $tweet->id)->count();
```

---

## 🚀 Performance Tips

```php
// Use eager loading to avoid N+1 queries
$tweets = Tweet::with('user', 'likes')->get();

// Use pluck for single column
$ids = $user->tweets()->pluck('id');

// Use exists() instead of count() for existence check
$exists = $tweet->likes()->exists();

// Add indexes on frequently queried columns
$table->index('user_id');
$table->index('created_at');

// Use pagination to limit results
$tweets->paginate(15);
```

---

## 📖 Usage Examples

### Create a Tweet
```php
// From controller
$tweet = auth()->user()->tweets()->create([
    'content' => 'Hello World!',
]);

// Response
return redirect()->route('tweets.index')->with('success', 'Tweet posted!');
```

### Like a Tweet
```php
// AJAX request
POST /tweets/1/like
Content-Type: application/json

// Response
{
    "status": "success",
    "action": "liked",
    "like_count": 5,
    "is_liked": true
}
```

### Get User Profile
```php
// Route
GET /profile/1

// Controller returns
return view('profiles.show', compact(
    'user',
    'tweets',
    'tweetCount',
    'likesReceived',
    'userLikes'
));
```

---

## ✅ Checklist for Implementation

- [x] Models with relationships
- [x] Controllers with CRUD
- [x] Routes with middleware
- [x] Views with forms
- [x] Migrations for tables
- [x] Authorization policies
- [x] Validation rules
- [x] JavaScript interactivity
- [x] CSS styling
- [x] Error handling
- [x] Documentation
- [x] Security measures

---

**Last Updated**: November 25, 2024
**Version**: 1.0.0
**Status**: Complete ✅
