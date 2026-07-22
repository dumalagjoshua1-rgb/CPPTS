<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Profile Settings - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Override browser autofill styles to keep dark inputs */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>

<body
    class="font-sans antialiased text-gray-900 bg-gradient-to-br from-cppts-blue to-cppts-blue-dark relative min-h-screen">
    <!-- Background decorative elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-white/5 blur-3xl"></div>
        <div class="absolute top-[60%] -right-[10%] w-[60%] h-[60%] rounded-full bg-white/5 blur-3xl"></div>
    </div>

    <!-- Top Navigation (Glassmorphism) -->
    <nav class="sticky top-0 z-50 w-full bg-white/10 backdrop-blur-md border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Back Link & Title -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}"
                        class="p-2 rounded-full text-blue-100 hover:text-white hover:bg-white/10 transition-colors focus:outline-none focus:ring-2 focus:ring-white/20"
                        title="Back to Dashboard">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Profile Settings</h1>
                </div>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <span class="text-blue-100 hidden md:block font-medium">{{ Auth::user()->name }}</span>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-2 text-blue-100 font-medium hover:text-white transition-colors p-2 rounded-lg hover:bg-white/10">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            <span class="hidden md:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="mb-10 text-center sm:text-left">
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Account Management</h2>
            <p class="mt-2 text-blue-100/70 font-medium">Update your profile details, manage security, and configure
                settings.</p>
        </div>

        <div class="space-y-8">
            <!-- Profile Information -->
            <div
                class="mb-6 bg-white/10 backdrop-blur-xl border border-white/20 shadow-[0_20px_50px_rgba(0,0,0,0.3)] rounded-3xl p-6 sm:p-8">
                <header class="mb-6">
                    <h3 class="text-xl font-bold text-white mb-1">Profile Information</h3>
                    <p class="text-sm text-blue-100/60 font-medium">Update your account's profile information and email
                        address.</p>
                </header>

                @if (session('status') === 'profile-updated')
                    <div
                        class="mb-6 px-4 py-3 bg-green-500/20 border border-green-500/50 rounded-xl flex items-center gap-3">
                        <svg class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="text-sm font-medium text-green-100">Profile updated successfully!</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-white/90 mb-2">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                                autofocus autocomplete="name"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/30 focus:bg-white/10 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/50 transition-all duration-300">
                            @error('name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-white/90 mb-2">Email
                                Address</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                                required autocomplete="username"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/30 focus:bg-white/10 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/50 transition-all duration-300">
                            @error('email')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                        <div
                            class="mt-4 p-4 bg-orange-500/10 border border-orange-500/30 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h4 class="text-sm font-bold text-orange-300 mb-1">Unverified Email Address</h4>
                                <p class="text-xs text-orange-200/70">Your email address requires verification to access all
                                    features.</p>
                            </div>
                            <button form="send-verification"
                                class="px-4 py-2 text-sm font-bold text-white bg-orange-500/20 hover:bg-orange-500/40 border border-orange-500/50 rounded-lg transition-colors whitespace-nowrap">
                                Re-send Email
                            </button>
                        </div>
                    @endif

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="px-6 py-3 rounded-xl text-white font-bold bg-cppts-blue hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-transparent transition-all duration-300 shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Update Password -->
            <div
                class="mb-6 bg-white/10 backdrop-blur-xl border border-white/20 shadow-[0_20px_50px_rgba(0,0,0,0.3)] rounded-3xl p-6 sm:p-8">
                <header class="mb-6">
                    <h3 class="text-xl font-bold text-white mb-1">Update Password</h3>
                    <p class="text-sm text-blue-100/60 font-medium">Ensure your account is using a long, random password
                        to stay secure.</p>
                </header>

                @if (session('status') === 'password-updated')
                    <div
                        class="mb-6 px-4 py-3 bg-green-500/20 border border-green-500/50 rounded-xl flex items-center gap-3">
                        <svg class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="text-sm font-medium text-green-100">Password updated successfully!</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <label for="update_password_current_password"
                            class="block text-sm font-semibold text-white/90 mb-2">Current Password</label>
                        <input id="update_password_current_password" name="current_password" type="password"
                            autocomplete="current-password" placeholder="••••••••"
                            class="w-full sm:max-w-md px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/30 focus:bg-white/10 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/50 transition-all duration-300">
                        @error('current_password', 'updatePassword')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="update_password_password"
                                class="block text-sm font-semibold text-white/90 mb-2">New Password</label>
                            <input id="update_password_password" name="password" type="password"
                                autocomplete="new-password" placeholder="••••••••"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/30 focus:bg-white/10 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/50 transition-all duration-300">
                            @error('password', 'updatePassword')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="update_password_password_confirmation"
                                class="block text-sm font-semibold text-white/90 mb-2">Confirm Password</label>
                            <input id="update_password_password_confirmation" name="password_confirmation"
                                type="password" autocomplete="new-password" placeholder="••••••••"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-white/30 focus:bg-white/10 focus:border-blue-400 focus:ring-2 focus:ring-blue-400/50 transition-all duration-300">
                            @error('password_confirmation', 'updatePassword')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="px-6 py-3 rounded-xl text-white font-bold bg-cppts-blue hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-transparent transition-all duration-300 shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Delete Account -->
            <div
                class="relative bg-white/10 backdrop-blur-xl border border-red-500/30 shadow-[0_20px_50px_rgba(0,0,0,0.3)] rounded-3xl p-6 sm:p-8 overflow-hidden">
                <!-- Red glow for danger zone -->
                <div
                    class="absolute -top-24 -right-24 w-48 h-48 bg-red-600/20 blur-3xl rounded-full pointer-events-none">
                </div>

                <div class="relative z-10">
                    <header class="mb-6">
                        <h3 class="text-xl font-bold text-red-400 mb-1">Delete Account</h3>
                        <p class="text-sm text-blue-100/60 font-medium max-w-2xl">
                            Once your account is deleted, all of its resources and data will be permanently deleted.
                            Before deleting your account, please download any data or information that you wish to
                            retain.
                        </p>
                    </header>

                    <div class="pt-2">
                        <button type="button"
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                            class="px-6 py-3 rounded-xl text-white font-bold bg-red-500/80 hover:bg-red-600 border border-red-400/50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-transparent transition-all duration-300 shadow-lg shadow-red-500/20 hover:shadow-red-500/40 hover:-translate-y-0.5">
                            Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Verification Email Form (Hidden) -->
    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
        <form id="send-verification" method="post" action="{{ route('verification.send') }}" style="display: none;">
            @csrf
        </form>
    @endif

    <x-system-modal />

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white rounded-lg">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-gray-900">
                Are you sure you want to delete your account?
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password and type "DELETE" to confirm you would like to permanently delete your account.
            </p>

            <div class="mt-6 text-left">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-gray-900 focus:border-red-400 focus:ring-2 focus:ring-red-400/50 transition-all duration-300"
                    placeholder="Password"
                />
                @error('password', 'userDeletion')
                    <p class="mt-2 text-sm text-red-500 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 text-left">
                <label for="delete_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirm Deletion</label>
                <input
                    id="delete_confirmation"
                    name="delete_confirmation"
                    type="text"
                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-300 text-gray-900 focus:border-red-400 focus:ring-2 focus:ring-red-400/50 transition-all duration-300"
                    placeholder="Type DELETE to confirm"
                />
                @error('delete_confirmation', 'userDeletion')
                    <p class="mt-2 text-sm text-red-500 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 rounded-xl text-gray-700 font-bold bg-gray-100 hover:bg-gray-200 transition-all duration-300">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-bold bg-red-600 hover:bg-red-700 transition-all duration-300 shadow-lg shadow-red-500/30 hover:-translate-y-0.5">
                    Delete Account
                </button>
            </div>
        </form>
    </x-modal>
</body>

</html>