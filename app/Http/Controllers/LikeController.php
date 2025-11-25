<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a like (toggle like/unlike).
     */
    public function store(Request $request, Tweet $tweet)
    {
        $user = auth()->user();

        // Check if user already liked this tweet
        $like = Like::where('user_id', $user->id)
            ->where('tweet_id', $tweet->id)
            ->first();

        if ($like) {
            // Unlike the tweet
            $like->delete();
            $action = 'unliked';
        } else {
            // Like the tweet
            Like::create([
                'user_id' => $user->id,
                'tweet_id' => $tweet->id,
            ]);
            $action = 'liked';
        }

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'action' => $action,
                'like_count' => $tweet->likes()->count(),
                'is_liked' => $tweet->isLikedBy($user),
            ]);
        }

        return redirect()->back()
            ->with('success', 'Tweet ' . $action . ' successfully!');
    }

    /**
     * Get like count for a tweet (API endpoint).
     */
    public function count(Tweet $tweet)
    {
        return response()->json([
            'like_count' => $tweet->likes()->count(),
        ]);
    }

    /**
     * Get users who liked a tweet.
     */
    public function getLikedUsers(Tweet $tweet)
    {
        $users = $tweet->likedBy()
            ->select('users.id', 'users.name', 'users.email')
            ->get();

        return response()->json([
            'status' => 'success',
            'users' => $users,
        ]);
    }

    /**
     * Check if current user has liked a tweet (API endpoint).
     */
    public function checkLike(Tweet $tweet)
    {
        $user = auth()->user();
        $isLiked = $tweet->isLikedBy($user);

        return response()->json([
            'is_liked' => $isLiked,
            'like_count' => $tweet->likes()->count(),
        ]);
    }
}
