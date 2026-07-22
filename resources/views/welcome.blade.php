<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Project Progress Tracking System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-900 bg-gradient-to-br from-cppts-blue to-cppts-blue-dark relative min-h-screen md:h-screen md:overflow-hidden">

    <!-- Decorative Orbs -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[5%] w-[40%] h-[40%] rounded-full bg-white/5 blur-[100px]"></div>
        <div class="absolute top-[50%] -right-[5%] w-[50%] h-[50%] rounded-full bg-white/5 blur-[100px]"></div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 flex flex-col min-h-screen md:h-screen items-center justify-center p-4 sm:p-8">

        <!-- Glassmorphism Card Wrapper -->
        <div
            class="w-full max-w-6xl h-auto md:h-full md:max-h-[90vh] bg-white/10 backdrop-blur-2xl border border-white/20 shadow-[0_30px_60px_rgba(0,0,0,0.4)] rounded-[2.5rem] overflow-hidden flex flex-col p-6 sm:p-10">

            <!-- Navbar -->
            <nav class="flex justify-between items-center mb-6 shrink-0 gap-4">
                <div class="shrink-0 flex items-center">
                    <img src="{{ asset('img/logo.png') }}" alt="CPPTS Logo" class="h-10 w-auto sm:h-16 drop-shadow-md">
                </div>

                <div
                    class="flex items-center gap-2 sm:gap-4 border border-white/10 rounded-full bg-white/5 p-1 backdrop-blur-md">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="px-4 sm:px-6 py-2 text-xs sm:text-sm font-semibold text-cppts-blue bg-white rounded-full hover:bg-gray-50 transition-all duration-300 shadow-lg">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-3 sm:px-5 py-2 text-xs sm:text-sm font-semibold text-white/90 hover:text-white transition-colors">Log
                                in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="px-3 sm:px-5 py-2 text-xs sm:text-sm font-semibold text-cppts-blue bg-white rounded-full hover:bg-gray-50 transition-all duration-300 shadow-lg">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>

            <!-- Main Content Area -->
            <div class="flex-grow flex flex-col justify-center">

                <!-- Hero Content -->
                <div class="text-center max-w-4xl mx-auto mb-6 sm:mb-8 shrink-0">
                    <h1
                        class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight mb-3 sm:mb-4 drop-shadow-sm">
                        Elevate Your Construction <br />
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-orange-300 via-cppts-accent to-orange-500 pb-1">Project
                            Tracking</span>
                    </h1>
                    <p class="text-sm sm:text-base md:text-lg text-blue-100/90 font-medium max-w-2xl mx-auto">
                        Automate tracking, detect anomalies via ML, and
                        analyze schedules with CPM — all in one unified platform.
                    </p>
                </div>

                <!-- Features Grid - Compact -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 text-left mb-4">
                    <!-- Feature 1 -->
                    <div
                        class="group p-4 sm:p-5 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 relative overflow-hidden">
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-cppts-accent to-orange-600 mb-3 sm:mb-4 shadow-lg shadow-orange-500/20 relative z-10">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mb-1 sm:mb-2 relative z-10">Schedule
                            Monitoring</h3>
                        <p class="text-blue-100/60 text-[10px] sm:text-xs leading-relaxed relative z-10 font-medium">
                            Accepts POW / CPM, identifies critical activities, and compares planned vs actual progress.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="group p-4 sm:p-5 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 relative overflow-hidden">
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 mb-3 sm:mb-4 shadow-lg shadow-blue-500/20 relative z-10">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mb-1 sm:mb-2 relative z-10">Live
                            Documentation</h3>
                        <p class="text-blue-100/60 text-[10px] sm:text-xs leading-relaxed relative z-10 font-medium">
                            Attach on-site photos and documents directly to tasks for remote collaboration and auditing.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="group p-4 sm:p-5 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-300 relative overflow-hidden">
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 mb-3 sm:mb-4 shadow-lg shadow-purple-500/20 relative z-10">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mb-1 sm:mb-2 relative z-10">Anomaly
                            Detection</h3>
                        <p class="text-blue-100/60 text-[10px] sm:text-xs leading-relaxed relative z-10 font-medium">
                            Analyzes ML time-series data to flag unusual progress patterns and prioritize anomalies
                            automatically.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Info -->
            <div
                class="mt-auto pt-4 border-t border-white/5 text-center text-white text-[10px] sm:text-xs font-medium tracking-wide shrink-0">
                &copy; {{ date('Y') }} CPPTS. Optimized for Full Vision.
            </div>

        </div>
    </div>

</body>

</html>