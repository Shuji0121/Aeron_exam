<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Follow a user
     */
    public function store(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Cannot follow yourself
        if ($currentUser->id === $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot follow yourself'
            ], 422);
        }

        // Check if already following
        if ($currentUser->isFollowing($user)) {
            return response()->json([
                'status' => 'already_following',
                'message' => 'Already following this user'
            ]);
        }

        // Follow the user
        $currentUser->following()->attach($user->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Following user',
            'is_following' => true,
            'followers_count' => $user->followers()->count()
        ]);
    }

    /**
     * Unfollow a user
     */
    public function destroy(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Check if following
        if (!$currentUser->isFollowing($user)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not following this user'
            ], 422);
        }

        // Unfollow the user
        $currentUser->following()->detach($user->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Unfollowed user',
            'is_following' => false,
            'followers_count' => $user->followers()->count()
        ]);
    }

    /**
     * Get follow status and counts
     */
    public function status(User $user)
    {
        $currentUser = auth()->user();

        return response()->json([
            'is_following' => $currentUser->isFollowing($user),
            'followers_count' => $user->followers()->count(),
            'following_count' => $user->following()->count()
        ]);
    }
}
