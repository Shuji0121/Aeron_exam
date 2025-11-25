# Button Functionality Guide

## Overview
All interactive button functionality in the Twitter Clone application is centralized in `/public/js/buttons.js`. This modular approach ensures clean code organization and easier maintenance.

## Button Handlers

### 1. Like/Heart Button (`like-btn`)
**Location:** Tweets feed, Tweet detail page

**HTML Structure:**
```html
<button class="like-btn" data-tweet-id="{{ $tweet->id }}">
    <svg>...</svg>
    <span class="like-count">{{ $tweet->likes_count }}</span>
</button>
```

**Functionality:**
- Sends POST request to `/tweets/{tweetId}/like`
- Updates like count in real-time
- Toggles SVG fill color (red when liked, gray when not)
- Includes error handling and CSRF token validation
- No page refresh required (AJAX)

**Response Format:**
```json
{
    "status": "success",
    "like_count": 5,
    "is_liked": true
}
```

### 2. Follow Button (`follow-btn`)
**Location:** User profile page

**HTML Structure:**
```html
<button class="follow-btn" data-user-id="{{ $user->id }}">
    Follow
</button>
```

**Functionality:**
- Toggles between "Follow" and "Following" states
- Updates button styling:
  - Following: Gray background (`bg-gray-300`)
  - Not Following: Blue background (`bg-blue-500`)
- Shows "Loading..." during action
- Currently client-side only (placeholder for backend integration)

**Future Enhancement:**
Backend integration should implement:
- POST endpoint `/users/{userId}/follow`
- Database table for follower relationships
- Response validation

### 3. Comment/Reply Button
**Location:** Tweet action buttons with `title="Reply"`

**HTML Structure:**
```html
<button title="Reply" class="text-gray-500 hover:text-blue-500 transition">
    <svg>...</svg>
</button>
```

**Functionality:**
- Currently shows alert: "Reply feature coming soon!"
- Placeholder UI ready for implementation
- Button structure and styling complete

**Future Enhancement:**
Implement:
- Comment modal/form
- POST endpoint `/tweets/{tweetId}/comment`
- Comment model and migration
- Comment display in tweet thread

### 4. Retweet Button
**Location:** Tweet action buttons with `title="Retweet"`

**HTML Structure:**
```html
<button title="Retweet" class="text-gray-500 hover:text-green-500 transition">
    <svg>...</svg>
</button>
```

**Functionality:**
- Currently shows alert: "Retweet feature coming soon!"
- Placeholder UI ready for implementation
- Button structure and styling complete

**Future Enhancement:**
Implement:
- Retweet model and migration
- POST endpoint `/tweets/{tweetId}/retweet`
- Retweet display logic
- Retweet counter

### 5. Share Button
**Location:** Tweet action buttons with `title="Share"`

**HTML Structure:**
```html
<button title="Share" class="text-gray-500 hover:text-blue-500 transition">
    <svg>...</svg>
</button>
```

**Functionality:**
- Uses native Web Share API when available (mobile)
- Fallback: Copies tweet to clipboard on desktop
- Shares: Tweet text, URL, and page title
- Shows "Copied to clipboard!" confirmation

**Browsers Supported:**
- Native Web Share: iOS Safari, Android Chrome/Firefox
- Clipboard Fallback: All modern browsers

### 6. Delete Button (`delete-btn`)
**Location:** Tweet actions (for tweet owner)

**HTML Structure:**
```html
<form method="POST" action="{{ route('tweets.destroy', $tweet) }}">
    @method('DELETE')
    @csrf
    <button class="delete-btn" type="submit">
        <svg>...</svg>
    </button>
</form>
```

**Functionality:**
- Shows confirmation dialog: "Are you sure you want to delete this tweet?"
- Only submits form if user confirms
- Prevents accidental deletion with `e.preventDefault()`

## Character Counter

**Location:** Tweet composer textarea

**HTML Structure:**
```html
<textarea maxlength="280" class="w-full">...</textarea>
<span class="text-xs md:text-sm text-gray-600">0/280</span>
```

**Functionality:**
- Updates counter on input and keyup events
- Color coding:
  - Gray (0-240): Normal
  - Yellow (241-260): Warning
  - Red (261-280): Limit approaching
- Updates in real-time as user types

## Initialization Flow

1. **HTML Loads** → Browser parses Blade templates
2. **External Scripts Load** → `buttons.js` loads with `defer` attribute
3. **DOM Content Loaded** → JavaScript event fires
4. **Handler Initialization** → All handlers attach to matching elements
5. **Ready for Interaction** → Users can click buttons

## File Structure

```
public/
├── js/
│   ├── buttons.js      ← All button handlers (NEW)
│   └── app.js          ← Other functionality
├── css/
│   └── app.css         ← Tailwind utilities
└── index.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php ← Imports buttons.js
    └── tweets/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php
```

## Event Handling Best Practices

All button handlers include:

1. **Event Prevention:**
   ```javascript
   e.preventDefault();        // Prevents default button action
   e.stopPropagation();      // Stops event bubbling
   ```

2. **Error Handling:**
   ```javascript
   .catch(error => {
       console.error('Error:', error);
       alert('Error performing action. Please try again.');
   });
   ```

3. **Null Checks:**
   ```javascript
   if (!csrfToken) {
       console.error('CSRF token not found');
       return;
   }
   ```

4. **Disabled State:**
   ```javascript
   this.disabled = true;      // Prevents multiple clicks
   // ... perform action
   this.disabled = false;     // Re-enable after completion
   ```

## CSRF Protection

All AJAX requests include CSRF token from meta tag:

```javascript
headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    'Content-Type': 'application/json'
}
```

Ensure layout includes:
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

## Testing Buttons

### Manual Testing Checklist

- [ ] **Like Button**
  - Click heart icon on tweet
  - Verify count increases without page refresh
  - Click again to unlike
  - Verify count decreases and color changes

- [ ] **Follow Button**
  - Navigate to user profile
  - Click "Follow" button
  - Verify button changes to "Following"
  - Click "Following" button
  - Verify button changes back to "Follow"

- [ ] **Share Button**
  - Click share icon on tweet
  - On mobile: Verify native share dialog appears
  - On desktop: Verify "Copied to clipboard!" message

- [ ] **Delete Button**
  - Click delete icon on own tweet
  - Verify confirmation dialog appears
  - Click Cancel - tweet should remain
  - Click Delete - tweet should be removed

- [ ] **Comment/Retweet Buttons**
  - Verify alert messages show for placeholder features
  - Verify UI is styled correctly

- [ ] **Character Counter**
  - Type in tweet composer
  - Verify counter updates in real-time
  - Verify color changes at 240 and 280 characters

## Performance Considerations

1. **Delegation:** All handlers use `querySelectorAll().forEach()` for efficient delegation
2. **Defer Loading:** Scripts load with `defer` attribute to prevent blocking page render
3. **Error Handling:** All catches prevent console errors that might freeze functionality
4. **Minimal DOM Manipulation:** Only updates necessary elements

## Browser Compatibility

| Feature | Chrome | Firefox | Safari | IE11 |
|---------|--------|---------|--------|------|
| AJAX    | ✅     | ✅      | ✅     | ❌   |
| Web Share API | ✅ | ✅ (Android) | ✅ (iOS) | ❌ |
| Clipboard API | ✅ | ✅ | ✅ | ❌ |
| querySelectorAll | ✅ | ✅ | ✅ | ✅ |

## Debugging Tips

1. **Check CSRF Token:**
   ```javascript
   console.log(document.querySelector('meta[name="csrf-token"]').content);
   ```

2. **Verify Button Selection:**
   ```javascript
   console.log(document.querySelectorAll('.like-btn').length);
   ```

3. **Monitor Network Requests:**
   - Open DevTools → Network tab
   - Perform action
   - Check POST request status (should be 200)

4. **Check Console for Errors:**
   - Open DevTools → Console tab
   - Look for red error messages
   - Most errors are caught and logged

## Future Enhancements

1. **Backend Follow System:**
   - Create `followers` table
   - Implement follow/unfollow API
   - Add follow persistence

2. **Comment System:**
   - Create `comments` table
   - Build comment modal
   - Add comment editing/deletion

3. **Retweet System:**
   - Create `retweets` table
   - Build retweet logic
   - Add retweet counter

4. **Real-time Updates:**
   - Implement WebSockets/Pusher
   - Update like counts in real-time for other users
   - Live feed updates

5. **Notifications:**
   - Create notifications table
   - Build notification bell
   - Add real-time notification dispatch

## Support

For issues or questions about button functionality:
1. Check console for error messages
2. Verify CSRF token is present in page HTML
3. Check Network tab for AJAX response status
4. Review this documentation for handler specifications
