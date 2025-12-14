<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VideoHub') }} - Modern Video Streaming Platform</title>
    <meta name="description" content="Experience premium video streaming with VideoHub - Your gateway to amazing content">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23667eea'><path d='M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z'/><path d='M21 12a9 9 0 11-18 0 9 9 0 0118 0z'/></svg>">

    <!-- Critical CSS Inline - Modern Purple Theme -->
    <style>
        html,body{height:100%;margin:0;padding:0;overflow-x:hidden}
        body{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%) fixed;background-attachment:fixed;background-repeat:no-repeat;background-size:cover;color:#1f2937;font-family:Inter,sans-serif;min-height:100vh}
        .glass-container{background:rgba(255,255,255,.95);backdrop-filter:blur(20px);border-radius:24px;border:1px solid rgba(255,255,255,.2);box-shadow:0 8px 32px rgba(31,38,135,.37)}
        .card{background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.08);border:1px solid rgba(0,0,0,.05)}
        .btn-primary{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;padding:12px 24px;border-radius:12px;font-weight:600;border:none;cursor:pointer;box-shadow:0 4px 15px rgba(102,126,234,.4)}
        .input-modern{background:#fff;border:2px solid #e5e7eb;color:#1f2937;border-radius:12px;padding:14px 16px;width:100%;font-size:16px}
        .input-modern:focus{border-color:#667eea;box-shadow:0 0 0 4px rgba(102,126,234,.1);outline:none}
        #page-loader{position:fixed;inset:0;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);z-index:9999;display:flex;align-items:center;justify-content:center}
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
    <meta name="msapplication-TileColor" content="#667eea">
    <meta name="msapplication-config" content="/browserconfig.xml">
</head>

<body class="font-sans antialiased">
    <div class="h-screen p-3 overflow-hidden">
        <div class="flex gap-3 max-w-7xl mx-auto h-full">
            <!-- Sidebar - Full Height -->
            <div class="sidebar w-60 h-full">
                @include('layouts.navigation-sidebar')
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 h-full overflow-auto">
                <!-- Main Container with Glass Effect -->
                <div class="glass-container h-full overflow-auto">
                    <!-- Top Navbar -->
                    <div class="header flex items-center justify-between">
                        @isset($header)
                            <h2 class="text-xl font-bold text-gray-800">{{ $header }}</h2>
                        @else
                            <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
                        @endisset
                        
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center space-x-2 bg-white/50 rounded-lg px-3 py-1.5 border border-white/30">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'User' }}&background=667eea&color=fff" 
                                     alt="Profile" class="w-6 h-6 rounded-full">
                                <span class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'User' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Page Content -->
                    <div class="flex-1">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- Fast Loading Indicator -->
    <div id="page-loader" class="fixed inset-0 z-50 flex items-center justify-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="text-center">
            <div class="w-12 h-12 border-3 border-white/30 border-t-white rounded-full animate-spin mb-3"></div>
            <p class="text-white text-sm">Loading VideoHub...</p>
        </div>
    </div>
    
    <script>
        // Hide loader when page is ready
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const loader = document.getElementById('page-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    setTimeout(() => loader.remove(), 300);
                }
            }, 100);
        });
    </script>
</body>

</html>