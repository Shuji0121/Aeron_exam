<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Models\User;
use Illuminate\Http\Request;

class TweetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of all tweets.
     */
    public function index()
    {
        $tweets = Tweet::with('user', 'likes')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('tweets.index', compact('tweets'));
    }

    /**
     * Show the form for creating a new tweet.
     */
    public function create()
    {
        return view('tweets.create');
    }

    /**
     * Store a newly created tweet in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:280|min:1',
        ], [
            'content.required' => 'Tweet content is required.',
            'content.max' => 'Tweet cannot exceed 280 characters.',
            'content.min' => 'Tweet must contain at least 1 character.',
        ]);

        $tweet = auth()->user()->tweets()->create($validated);

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet posted successfully!');
    }

    /**
     * Display the specified tweet.
     */
    public function show(Tweet $tweet)
    {
        $tweet->load('user', 'likes');
        return view('tweets.show', compact('tweet'));
    }

    /**
     * Show the form for editing the specified tweet.
     */
    public function edit(Tweet $tweet)
    {
        $this->authorize('update', $tweet);
        return view('tweets.edit', compact('tweet'));
    }

    /**
     * Update the specified tweet in storage.
     */
    public function update(Request $request, Tweet $tweet)
    {
        $this->authorize('update', $tweet);

        $validated = $request->validate([
            'content' => 'required|string|max:280|min:1',
        ], [
            'content.required' => 'Tweet content is required.',
            'content.max' => 'Tweet cannot exceed 280 characters.',
            'content.min' => 'Tweet must contain at least 1 character.',
        ]);

        $tweet->update([
            'content' => $validated['content'],
            'edited_at' => now(),
        ]);

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet updated successfully!');
    }

    /**
     * Remove the specified tweet from storage.
     */
    public function destroy(Tweet $tweet)
    {
        $this->authorize('delete', $tweet);

        $tweet->likes()->delete();
        $tweet->delete();

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet deleted successfully!');
    }

    /**
     * Search tweets by content or author.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return redirect()->route('tweets.index');
        }

        $tweets = Tweet::with('user', 'likes')
            ->where('content', 'like', '%' . $query . '%')
            ->orWhereHas('user', function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('tweets.index', compact('tweets'));
    }
}
