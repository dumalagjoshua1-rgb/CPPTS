<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profile Settings - CPPTS</title>
    <style>
        /* CPPTS Theme Variables - Updated for Brand Consistency */
        :root {
            --brand-blue: #0056A3;
            --brand-orange: #FF8200;
            --brand-white: #FFFFFF;
            --brand-dark: #222222;

            --primary-color: var(--brand-blue);
            --secondary-color: var(--brand-white);
            --accent-color: var(--brand-orange);
            --text-color: var(--brand-dark);
            --bg-color: #F4F7F6;
            
            --success-color: #2ecc71;
            --warning-color: #f1c40f;
            --danger-color: #e74c3c;
            --font-family: 'Arial', sans-serif;
            --card-bg: var(--brand-white);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
        }

        /* Top Navigation */
        .top-nav {
            background-color: var(--brand-blue);
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-nav h1 {
            font-size: 1.5rem;
            color: var(--brand-white);
            font-weight: 600;
        }

        .top-nav .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .top-nav a {
            color: var(--brand-white);
            text-decoration: none;
            transition: opacity 0.3s;
            font-weight: 500;
        }

        .top-nav a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        /* Main Container */
        .profile-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 1.8rem;
            color: var(--brand-blue);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .page-header p {
            font-size: 0.95rem;
            color: #666;
        }

        /* Card Sections */
        .profile-card {
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 5px solid var(--brand-blue);
            border-top: 1px solid #eee;
            border-right: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }

        .profile-card h3 {
            font-size: 1.4rem;
            color: var(--brand-blue);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .profile-card p.description {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 25px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
            font-size: 0.95rem;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 12px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 6px;
            color: #333;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--brand-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 163, 0.1);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .success-message {
            background-color: rgba(46, 204, 113, 0.12);
            border-left: 4px solid var(--success-color);
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: var(--success-color);
            font-weight: 500;
        }

        /* Buttons */
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--brand-blue);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 86, 163, 0.2);
        }

        .btn-danger {
            background-color: transparent;
            color: var(--danger-color);
            border: 1.5px solid var(--danger-color);
        }

        .btn-danger:hover {
            background-color: var(--danger-color);
            color: white;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.2);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        /* Delete Section Specific */
        .delete-card {
            border-left-color: var(--danger-color);
        }

        .delete-card h3 {
            color: var(--danger-color);
        }
    </style>
</head>
<body>

    <div class="top-nav">
        <h1>CPPTS - Profile Settings</h1>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">← Back to Dashboard</a>
            <span style="opacity: 0.6;">|</span>
            <button style="background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center; padding: 5px; border-radius: 50%; transition: background 0.3s;" onmouseover="this.style.backgroundColor='rgba(255,255,255,0.1)'" onmouseout="this.style.backgroundColor='transparent'">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </button>
            <span>{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">🚪 Logout</a>
            </form>
        </div>
    </div>

    <div class="profile-container">
        <div class="page-header">
            <h2>Profile Settings</h2>
            <p>Update your account information and manage your profile</p>
        </div>

        <!-- Update Profile Information -->
        <div class="profile-card">
            <h3>Profile Information</h3>
            <p class="description">Update your account's profile information and email address.</p>

            @if (session('status') === 'profile-updated')
                <div class="success-message">
                    ✓ Profile updated successfully!
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div style="margin-top: 15px; padding: 12px; background-color: rgba(241, 196, 15, 0.2); border-left: 4px solid var(--warning-color); border-radius: 4px;">
                        <p style="color: var(--warning-color); font-size: 0.9rem;">
                            Your email address is unverified.
                            <button form="send-verification" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.85rem; margin-left: 10px;">
                                Click here to re-send the verification email.
                            </button>
                        </p>
                    </div>
                @endif

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="profile-card">
            <h3>Update Password</h3>
            <p class="description">Ensure your account is using a long, random password to stay secure.</p>

            @if (session('status') === 'password-updated')
                <div class="success-message">
                    ✓ Password updated successfully!
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group">
                    <label for="update_password_current_password">Current Password</label>
                    <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password">
                    @error('current_password', 'updatePassword')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="update_password_password">New Password</label>
                    <input id="update_password_password" name="password" type="password" autocomplete="new-password">
                    @error('password', 'updatePassword')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="update_password_password_confirmation">Confirm Password</label>
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                    @error('password_confirmation', 'updatePassword')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="profile-card delete-card">
            <h3>Delete Account</h3>
            <p class="description">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>

            <div class="form-actions">
                <button type="button" class="btn btn-danger" onclick="if(confirm('Are you sure you want to delete your account? This action cannot be undone.')) { document.getElementById('delete-account-form').submit(); }">
                    Delete Account
                </button>
            </div>

            <form id="delete-account-form" method="POST" action="{{ route('profile.destroy') }}" style="display: none;">
                @csrf
                @method('delete')
            </form>
        </div>

    </div>

    <!-- Verification Email Form (Hidden) -->
    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <form id="send-verification" method="post" action="{{ route('verification.send') }}" style="display: none;">
            @csrf
        </form>
    @endif

</body>
</html>
