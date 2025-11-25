<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get all tweets posted by the user.
     */
    public function tweets(): HasMany
    {
        return $this->hasMany(Tweet::class);
    }

    /**
     * Get all likes made by the user.
     */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Get all tweets liked by the user through the likes relationship.
     */
    public function likedTweets(): BelongsToMany
    {
        return $this->belongsToMany(Tweet::class, 'likes');
    }

    /**
     * Get all users that this user is following.
     */
    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }

    /**
     * Get all users that are following this user.
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }

    /**
     * Check if this user is following another user.
     */
    public function isFollowing(User $user): bool
    {
        return $this->following()->where('users.id', $user->id)->exists();
    }

    /**
     * Check if this user is followed by another user.
     */
    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('users.id', $user->id)->exists();
    }

    /**
     * Get all messages sent by this user.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Get all messages received by this user.
     */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

    /**
     * Get conversation with another user.
     */
    public function conversationWith(User $user)
    {
        return Message::where(function ($query) use ($user) {
            $query->where('sender_id', $this->id)
                  ->where('recipient_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('sender_id', $user->id)
                  ->where('recipient_id', $this->id);
        })->orderBy('created_at', 'asc');
    }

    /**
     * Get list of users this user has messaged or been messaged by.
     */
    public function messageConversations()
    {
        return User::whereIn('id', function ($query) {
            $query->select('sender_id')
                  ->from('messages')
                  ->where('recipient_id', $this->id)
                  ->union(
                      User::select('recipient_id')
                          ->from('messages')
                          ->where('sender_id', $this->id)
                  );
        })->get();
    }

    /**
     * Get total count of tweets by the user.
     */
    public function getTweetCountAttribute(): int
    {
        return $this->tweets()->count();
    }

    /**
     * Get total count of likes received on all tweets.
     */
    public function getTotalLikesReceivedAttribute(): int
    {
        return Like::whereIn('tweet_id', $this->tweets()->pluck('id'))->count();
    }

    /**
     * Get the URL for the user's profile.
     */
    public function getProfileUrlAttribute(): string
    {
        return route('profile.show', $this->id);
    }
}
