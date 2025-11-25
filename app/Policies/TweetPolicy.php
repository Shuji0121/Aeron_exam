<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tweet;

class TweetPolicy
{
    /**
     * Determine if the user can view any tweets.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view the tweet.
     */
    public function view(?User $user, Tweet $tweet): bool
    {
        return true;
    }

    /**
     * Determine if the user can create tweets.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the tweet.
     */
    public function update(User $user, Tweet $tweet): bool
    {
        return $user->id === $tweet->user_id;
    }

    /**
     * Determine if the user can delete the tweet.
     */
    public function delete(User $user, Tweet $tweet): bool
    {
        return $user->id === $tweet->user_id;
    }

    /**
     * Determine if the user can restore the tweet.
     */
    public function restore(User $user, Tweet $tweet): bool
    {
        return $user->id === $tweet->user_id;
    }

    /**
     * Determine if the user can permanently delete the tweet.
     */
    public function forceDelete(User $user, Tweet $tweet): bool
    {
        return $user->id === $tweet->user_id;
    }
}
