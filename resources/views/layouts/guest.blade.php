<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Library System') }}</title>

        <link rel="icon" href="{{ asset('schoollogo/logo.svg') }}" type="image/svg+xml">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex items-center justify-center bg-secondary">
            <div class="w-full max-w-md">
                {{-- School Branding --}}
                <div class="text-center mb-6">
                    <img src="{{ asset('schoollogo/logo.svg') }}" alt="School Logo" class="w-20 h-20 mx-auto rounded-full bg-white p-1 shadow-md">
                    <h1 class="mt-3 text-xl font-bold text-primary-dark">{{ \App\Models\Setting::get('school_name', 'My Elementary School') }}</h1>
                    <p class="text-sm text-gray-600">Library Management System</p>
                </div>

                {{-- Card --}}
                <div class="bg-white shadow-lg rounded-xl px-8 py-6">
                    {{ $slot }}
                </div>

                @php
                    $schoolId = \App\Models\Setting::get('school_id', '');
                    $schoolAddress = \App\Models\Setting::get('school_address', '');
                @endphp
                @if($schoolId || $schoolAddress)
                    <p class="text-center text-xs text-gray-400 mt-6">
                        @if($schoolId)School ID: {{ $schoolId }}@endif
                        @if($schoolId && $schoolAddress) &middot; @endif
                        @if($schoolAddress){{ $schoolAddress }}@endif
                    </p>
                @endif
            </div>
        </div>
    </body>
</html>
