# Twitter-Like Social Media Application - Project Overview

## 📋 Project Description

A full-featured Twitter-like social media platform built with Laravel and Tailwind CSS. This application allows users to create, share, and interact with tweets in a modern, responsive interface. Users can manage their own tweets, like others' content, and view comprehensive user profiles.

---

## ✨ Core Features Implementation Plan

### 1. **User Authentication** (40 points)
- ✅ User registration with name, email, and password
- ✅ User login and logout functionality
- ✅ Protected routes (only authenticated users can tweet and like)
- ✅ Password hashing and security (Laravel built-in)
- ✅ Session management

**Implementation Details:**
- Use Laravel's built-in authentication scaffolding
- Routes protected with `auth` middleware
- Password hashing with bcrypt (Laravel default)

### 2. **Tweet Management** (40 points)

#### Create Tweet
- Form to create a new tweet (max 280 characters)
- Display character count (real-time with JavaScript)
- Store tweet with `user_id` and timestamp
- Validation on both client and server side

#### Display Tweets
- Show all tweets from all users on the homepage
- Display tweet content, author name, and timestamp
- Order tweets by newest first (DESC by created_at)
- Paginate tweets (optional: 15 per page)

#### Edit Tweet
- Users can edit only their own tweets
- Update tweet content
- Show "edited" indicator if tweet was modified (with edited_at timestamp)
- Validation to prevent exceeding 280 characters

#### Delete Tweet
- Users can delete only their own tweets
- Confirmation prompt before deletion (JavaScript modal)
- Remove tweet from database
- Remove associated likes when tweet is deleted

### 3. **Like System** (40 points)
- Users can like any tweet (including their own)
- Users can unlike tweets they've previously liked
- Display like count on each tweet
- Show visual indicator if current user has liked a tweet (filled heart)
- One user can only like a tweet once (database constraint)
- **Bonus:** Likes update without full page refresh using AJAX

**Database Design:**
```
likes table:
- id (primary key)
- user_id (foreign key → users)
- tweet_id (foreign key → tweets)
- created_at, updated_at
- unique constraint: (user_id, tweet_id)
```

### 4. **User Profile** (40 points)
- Display user's profile page
- Show user's name and join date
- List all tweets by that user
- Show total tweet count and total likes received
- Profile stats dashboard
- Option to edit own profile (stretch goal)

---

## 🗄️ Database Design (40 points)

### Migration Structure

```
Users Table:
- id (PK)
- name (string)
- email (unique)
- password (hashed)
- created_at, updated_at

Tweets Table:
- id (PK)
- user_id (FK → users)
- content (text, max 280 chars)
- created_at, updated_at
- edited_at (nullable, for tracking edits)

Likes Table:
- id (PK)
- user_id (FK → users)
- tweet_id (FK → tweets)
- created_at, updated_at
- unique: (user_id, tweet_id)
```

### Key Relationships
- User → has many Tweets
- User → has many Likes
- Tweet → belongs to User
- Tweet → has many Likes
- Like → belongs to User
- Like → belongs to Tweet

---

## 💻 Code Quality Standards (40 points)

### Controllers
- `AuthController` - Registration, Login, Logout
- `TweetController` - CRUD operations for tweets
- `LikeController` - Like/Unlike functionality
- `ProfileController` - User profile display

### Models
- `User` - with relationships and custom methods
- `Tweet` - with relationships and validation
- `Like` - pivot model with constraints

### Blade Components
- `tweet-card.blade.php` - Reusable tweet component
- `tweet-form.blade.php` - Tweet creation form
- `user-profile-header.blade.php` - Profile section
- Proper form validation error displays

### Validation
- Server-side validation in controllers
- Custom validation rules where needed
- Clear error messages for users

---

## 🎨 UI/UX Design (40 points)

### Design Features
- Responsive design (Mobile-first approach)
- Clean, modern interface using Tailwind CSS
- Consistent styling throughout application
- Icon usage (Font Awesome or similar)
- Loading states and transitions
- Proper spacing and typography

### Pages/Views
1. **Home/Dashboard** - All tweets feed
2. **Tweet Detail** - Single tweet with engagement metrics
3. **User Profile** - User information and their tweets
4. **Create/Edit Tweet Modal** - Tweet composition interface
5. **Authentication Pages** - Login and Register

### Responsive Breakpoints
- Mobile: < 640px
- Tablet: 640px - 1024px
- Desktop: > 1024px

---

## 📦 Technical Stack

| Component | Technology |
|-----------|-----------|
| Framework | Laravel (PHP) |
| Database | MySQL |
| Frontend | Blade Templates |
| Styling | Tailwind CSS |
| Scripting | JavaScript/Alpine.js |
| Authentication | Laravel Auth |
| Validation | Laravel Validation |

---

## 📝 Documentation Requirements (20 points)

This README should include:
- ✅ Project description and purpose
- ✅ Features implemented
- ✅ Installation instructions
- ✅ Database setup steps
- ✅ Screenshots of the application
- ✅ Credits (mention AI tools used and how)

---

## 🚀 Deployment & Hosting (20 points)

### Deployment Strategy
- Deploy to Laravel Cloud (or alternative hosting)
- Ensure environment variables are properly configured
- Database migrations run on production
- Asset compilation (Vite) for production

### Requirements
- ✅ Live application URL provided
- ✅ Application remains accessible during grading (min 2 weeks)
- ✅ Proper error logging and monitoring
- ✅ HTTPS enabled

---

## 📂 Project Structure

```
twitter/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── TweetController.php
│   │       ├── LikeController.php
│   │       └── ProfileController.php
│   └── Models/
│       ├── User.php
│       ├── Tweet.php
│       └── Like.php
├── database/
│   └── migrations/
│       ├── xxxx_create_tweets_table.php
│       ├── xxxx_create_likes_table.php
│       └── ...
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   ├── tweets/
│   │   ├── profiles/
│   │   └── components/
│   ├── css/
│   │   └── app.css (Tailwind)
│   └── js/
│       └── app.js
├── routes/
│   ├── web.php
│   └── api.php
└── README.md (Detailed documentation)
```

---

## ✅ Implementation Checklist

### Phase 1: Setup & Authentication
- [ ] Set up Laravel project with auth scaffolding
- [ ] Create database migrations
- [ ] Implement user registration
- [ ] Implement user login/logout
- [ ] Create protected route middleware

### Phase 2: Tweet Management
- [ ] Create Tweet model and migration
- [ ] Build tweet controller (CRUD)
- [ ] Create tweet creation form
- [ ] Implement tweet display/listing
- [ ] Add tweet edit functionality
- [ ] Add tweet delete with confirmation
- [ ] Add "edited" indicator

### Phase 3: Like System
- [ ] Create Like model and migration
- [ ] Build like/unlike functionality
- [ ] Add like count display
- [ ] Show user's like status
- [ ] Implement AJAX like toggle (bonus)

### Phase 4: User Profile
- [ ] Create profile page
- [ ] Display user information
- [ ] Show user's tweets
- [ ] Calculate stats (tweet count, likes received)
- [ ] Add profile link to tweets

### Phase 5: UI/UX & Styling
- [ ] Design responsive layout
- [ ] Style authentication pages
- [ ] Style tweet feed
- [ ] Style profile page
- [ ] Add interactive elements
- [ ] Test on mobile devices

### Phase 6: Testing & Deployment
- [ ] Test all features thoroughly
- [ ] Fix bugs and edge cases
- [ ] Deploy to hosting platform
- [ ] Test live application
- [ ] Document deployment process

---

## 🎯 Scoring Breakdown

| Category | Points |
|----------|--------|
| User Authentication | 40 |
| Tweet Management | 40 |
| Like System | 40 |
| User Profile | 40 |
| Database Design | 40 |
| Code Quality | 40 |
| UI/UX Design | 40 |
| Documentation | 20 |
| Deployment | 20 |
| **TOTAL** | **320** |

---

## 🛠️ Development Tips

1. **Use Laravel's tinker** to test relationships during development
2. **Implement soft deletes** for tweets (bonus security feature)
3. **Add rate limiting** to prevent spam
4. **Use Laravel factories** for seeding test data
5. **Implement query optimization** (eager loading)
6. **Add logging** for debugging

---

## 📚 Resources

- [Laravel Official Documentation](https://laravel.com/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Laravel Eloquent Relationships](https://laravel.com/docs/eloquent-relationships)
- [Laravel Authentication](https://laravel.com/docs/authentication)

---

## 📞 Support

For issues or questions during development, refer to:
- Laravel documentation and official forums
- Stack Overflow (tag: laravel)
- Community Discord servers

---

**Last Updated:** November 25, 2025
**Status:** Ready for Development
