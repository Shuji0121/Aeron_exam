<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Like;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display the specified user's profile.
     */
    public function show(User $user)
    {
        // Get user's tweets with their likes
        $tweets = $user->tweets()
            ->with('user', 'likes')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate stats
        $tweetCount = $user->tweets()->count();
        $likesReceived = Like::whereIn('tweet_id', $user->tweets()->pluck('id'))->count();

        // Get user's likes
        $userLikes = $user->likes()->count();
        
        // Get follower/following counts
        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();

        return view('profiles.show', compact(
            'user',
            'tweets',
            'tweetCount',
            'likesReceived',
            'userLikes',
            'followersCount',
            'followingCount'
        ));
    }

    /**
     * Display the current authenticated user's profile.
     */
    public function dashboard()
    {
        $user = auth()->user();
        return redirect()->route('profile.show', $user->id);
    }

    /**
     * Get user profile data (API endpoint).
     */
    public function getProfileData(User $user)
    {
        $tweetCount = $user->tweets()->count();
        $likesReceived = Like::whereIn('tweet_id', $user->tweets()->pluck('id'))->count();
        $userLikes = $user->likes()->count();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at->format('M d, Y'),
            ],
            'stats' => [
                'tweets' => $tweetCount,
                'likes_received' => $likesReceived,
                'likes_given' => $userLikes,
            ],
        ]);
    }

    /**
     * Display all users for discovery.
     */
    public function index()
    {
        $users = User::withCount(['tweets', 'likes'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('profiles.index', compact('users'));
    }

    /**
     * Get user's recent activity.
     */
    public function activity(User $user)
    {
        $recentTweets = $user->tweets()
            ->with('likes')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentLikes = $user->likes()
            ->with('tweet.user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'recent_tweets' => $recentTweets,
            'recent_likes' => $recentLikes,
        ]);
    }
}
