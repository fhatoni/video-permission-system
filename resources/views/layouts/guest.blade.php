<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VideoHub') }} - Welcome</title>
    <meta name="description" content="Join VideoHub - Simple and clean video streaming platform">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%233b82f6'><path d='M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z'/><path d='M21 12a9 9 0 11-18 0 9 9 0 0118 0z'/></svg>">

    <!-- Critical CSS Inline - Modern Purple Theme -->
    <style>
        html,body{height:100%;margin:0;padding:0;overflow-x:hidden}
        body{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%) fixed;background-attachment:fixed;background-repeat:no-repeat;background-size:cover;color:#1f2937;font-family:Inter,sans-serif;min-height:100vh}
        .glass-container{background:rgba(255,255,255,.95);backdrop-filter:blur(20px);border-radius:24px;border:1px solid rgba(255,255,255,.2);box-shadow:0 8px 32px rgba(31,38,135,.37)}
        .card{background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.08);border:1px solid rgba(0,0,0,.05)}
        .btn-primary{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;padding:12px 24px;border-radius:12px;font-weight:600;border:none;cursor:pointer;box-shadow:0 4px 15px rgba(102,126,234,.4)}
        .input-modern{background:#fff;border:2px solid #e5e7eb;color:#1f2937;border-radius:12px;padding:14px 16px;width:100%;font-size:16px}
        .input-modern:focus{border-color:#667eea;box-shadow:0 0 0 4px rgba(102,126,234,.1);outline:none}
        .text-primary{color:#667eea;font-weight:600}
        .animate-spin{animation:spin 1s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}
    </style>
    
    <!-- Load remaining CSS async -->
    @vite(['resources/css/app.css'])
    
    <!-- Load JS async -->
    @vite(['resources/js/app.js'])

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    
    <!-- Additional Meta Tags -->
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="VideoHub">
</head>

<body class="font-sans antialiased">
    <div class="h-screen flex overflow-hidden">
        
        <!-- Left Side - Logo and Description -->
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center items-center p-12 relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.3) 1px, transparent 0); background-size: 40px 40px;"></div>
            </div>
            
            <div class="relative z-10 text-center animate-fade-in">
                <div class="w-24 h-24 bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl flex items-center justify-center shadow-2xl mb-8 mx-auto">
                    <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                
                <h1 class="text-5xl font-bold text-white mb-6">{{ config('app.name', 'VideoHub') }}</h1>
                <p class="text-xl text-white/90 mb-4">Modern Video Streaming Platform</p>
                <p class="text-lg text-white/70 max-w-md leading-relaxed">
                    Experience premium video streaming with cutting-edge technology and modern design. 
                    Your gateway to amazing content.
                </p>
                
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 lg:p-12 bg-white/5 backdrop-blur-sm">
            <!-- Mobile Logo (visible only on small screens) -->
            <div class="lg:hidden mb-8 text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl flex items-center justify-center shadow-lg mb-4 mx-auto">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">{{ config('app.name', 'VideoHub') }}</h1>
            </div>

            <!-- Login Form Container -->
            <div class="w-full max-w-md">
                <div class="glass-container p-8 animate-slide-up">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-white/60 text-sm">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'VideoHub') }}. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>

</html>