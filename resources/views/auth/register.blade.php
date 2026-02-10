<x-guest-layout>
    <style>
        /* Override guest layout styles with inline CSS matching welcome.blade.php theme */
        :root {
            --brand-blue: #0056A3;
            --brand-orange: #FF8200;
            --brand-white: #FFFFFF;
            --brand-dark: #222222;
            
            --bg-gradient: linear-gradient(135deg, #0056A3 0%, #004481 100%);
            --font-family: 'Arial', sans-serif;
        }

        body {
            background: var(--bg-gradient) !important;
            font-family: var(--font-family) !important;
        }
        
        /* Make the outer wrapper transparent so body gradient shows */
        .min-h-screen.bg-cppts-primary {
            background-color: transparent !important;
        }

        /* Style the card container (from guest layout) */
        .w-full.sm\:max-w-md.bg-cppts-secondary {
            background-color: var(--brand-white) !important;
            color: var(--brand-dark) !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2) !important;
            border-radius: 16px !important;
        }

        .signup-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 0.95rem;
            color: var(--brand-dark) !important;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background-color: #f8f9fa;
            color: var(--brand-dark);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: var(--brand-blue);
            outline: none;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(0, 86, 163, 0.1);
        }

        .btn-submit {
            padding: 14px;
            font-size: 1.1rem;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: var(--brand-blue);
            color: var(--brand-white);
            margin-top: 15px;
            width: 100%;
        }

        .btn-submit:hover {
            background-color: #004481;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 86, 163, 0.3);
        }

        .footer-links {
            margin-top: 25px;
            font-size: 0.9rem;
            text-align: center;
        }

        .footer-links a {
            color: var(--brand-orange);
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .footer-links a:hover {
            color: #d96e00;
            text-decoration: underline;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--brand-blue);
            font-weight: 700;
            text-align: center;
        }

        p.intro {
            margin-bottom: 25px;
            font-size: 0.95rem;
            opacity: 0.9;
            color: #666;
            text-align: center;
        }

        .register-logo {
            width: 110px;
            height: auto;
            margin: 0 auto;
        }
    </style>
    <div>
        <img src="{{ asset('img/logo.png') }}" alt="Logo" class="register-logo">
    </div>
    <h2>Create Your Account</h2>
    <p class="intro">Start your free trial today and revolutionize your project tracking.</p>

    <form class="signup-form" method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name">{{ __('Full Name') }}</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">{{ __('Work Email') }}</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">{{ __('Choose Password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn-submit">{{ __('Complete Registration') }}</button>
    </form>

    <div class="footer-links">
        Already have an account? <a href="{{ route('login') }}">{{ __('Log In Here') }}</a>
    </div>
</x-guest-layout>
