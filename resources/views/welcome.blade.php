<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Project Progress Tracking System</title>
    <style>
        /* Basic Reset and Variables */
        :root {
            --brand-blue: #0056A3;
            --brand-orange: #FF8200;
            --brand-white: #FFFFFF;
            --brand-dark: #222222;
            
            --bg-gradient: linear-gradient(135deg, #0056A3 0%, #004481 100%);
            --font-family: 'Arial', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background: var(--bg-gradient);
            color: var(--brand-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }

        /* Container for the main content */
        .cover-container {
            overflow: hidden;
            max-width: 950px;
            padding: 25px;
            border-radius: 16px;
            background-color: var(--brand-white);
            background-image: url("img/landpagebg2.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .landing-logo {
            max-width: 110px;
            margin-left: 20px;
            height: auto;
        }


        /* Title Styling */
        h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--brand-blue);
            font-weight: 700;
        }

        /* Subtitle/Description */
        p.tagline {
            font-size: 1.25rem;
            margin-bottom: 50px;
            line-height: 1.6;
            color: #555;
            font-weight: 300;
        }

        /* --- New Feature Section Styles --- */
        .features-grid {
            display: flex;
            justify-content: space-between;
            gap: 25px;
            margin-bottom: 50px;
            padding: 0;
            border: none;
        }

        .feature-item {
            flex-basis: 32%;
            backdrop-filter: blur(10px);
            padding: 25px 20px;
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid #0056A3;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
            border-color: var(--brand-blue);
        }

        .feature-item h3 {
            font-size: 1.2rem;
            color: var(--brand-orange);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .feature-item p {
            font-size: 0.95rem;
            margin-bottom: 0;
            color: #0b0a0aff;
            line-height: 1.5;
        }

        /* Button Group Styling */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        /* Button Styling */
        .btn {
            padding: 14px 40px;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 160px;
        }

        .btn-login {
            background-color: var(--brand-blue);
            color: var(--brand-white);
            border: 2px solid var(--brand-blue);
        }

        .btn-signup {
            background-color: transparent;
            color: var(--brand-blue);
            border: 2px solid var(--brand-blue);
        }

        /* Hover Effects */
        .btn-login:hover {
            background-color: #004481;
            border-color: #004481;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 86, 163, 0.3);
        }

        .btn-signup:hover {
            background-color: var(--brand-blue);
            color: var(--brand-white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 86, 163, 0.3);
        }

        .land-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

    <div class="cover-container">
        <div class="land-nav">
            <img src="{{ asset('img/logo.png') }}" alt="CPPTS Logo" class="landing-logo">
            <div class="button-group">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-login">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-signup">Register</a>
                    @endif
                @endauth
            @endif
        </div>
        </div>
        <h1>Construction Project Progress Tracking System</h1>
        <p class="tagline">
            Making construction progress visible.
        </p>

        <div class="features-grid">
            <div class="feature-item">
                <h3>🗓️ Schedule Monitoring</h3>
                <p>Accepts project schedules (POW / CPM)<br>
                    Identifies critical activities<br>
                    Compares planned vs actual progress (SWA)</p>
            </div>
            <div class="feature-item">
                <h3>📸 Photo & Document Upload</h3>
                <p>Attach on-site photos and critical documents directly to tasks for easy collaboration and auditing.</p>
            </div>
            <div class="feature-item">
                <h3>📊 Anomaly Detection</h3>
                <p>Analyzes time-series progress data<br>
                    Flags unusual or inconsistent progress patterns<br>
                    Prioritizes anomalies on critical path activities</p>
            </div>
        </div>
    </div>

</body>
</html>
