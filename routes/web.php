<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\MessageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home page - redirect to tweets
Route::get('/', function () {
    return redirect()->route('tweets.index');
});

// Tweet Routes
Route::get('/tweets/search', [TweetController::class, 'search'])->name('tweets.search');
Route::resource('tweets', TweetController::class);

// Like Routes (API endpoints)
Route::post('/tweets/{tweet}/like', [LikeController::class, 'store'])->name('tweets.like')->middleware('auth');
Route::get('/tweets/{tweet}/like-count', [LikeController::class, 'count'])->name('tweets.like-count');
Route::get('/tweets/{tweet}/check-like', [LikeController::class, 'checkLike'])->name('tweets.check-like')->middleware('auth');
Route::get('/tweets/{tweet}/liked-users', [LikeController::class, 'getLikedUsers'])->name('tweets.liked-users');

// Follow Routes (API endpoints)
Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('users.follow')->middleware('auth');
Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('users.unfollow')->middleware('auth');
Route::get('/users/{user}/follow-status', [FollowController::class, 'status'])->name('users.follow-status')->middleware('auth');

// Message Routes
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'inbox'])->name('messages.inbox');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{user}/get', [MessageController::class, 'getMessages'])->name('messages.get');
    Route::get('/messages/unread/count', [MessageController::class, 'unreadCount'])->name('messages.unread-count');
});

// Profile Routes
Route::get('/profiles', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/{user}/api', [ProfileController::class, 'getProfileData'])->name('profile.api');
Route::get('/profile/{user}/activity', [ProfileController::class, 'activity'])->name('profile.activity');
Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// Authentication routes (Laravel Breeze or manual implementation)
Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    
    Route::post('/register', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        auth()->login($user);

        return redirect()->route('tweets.index')->with('success', 'Registration successful!');
    });

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('tweets.index'))->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    })->name('logout');
});
