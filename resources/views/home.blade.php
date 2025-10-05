@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-8">
            <h1 class="font-display text-3xl font-bold text-gray-900 dark:text-white mb-4">
                Welcome back, {{ auth()->user()->name }}!
            </h1>
            <p class="text-gray-600 dark:text-gray-300">
                Your personal weather dashboard
            </p>
        </div>

        <div class="text-center">
            <a href="{{ route('weather.dashboard') }}" class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-2xl text-lg font-semibold transition-colors duration-200">
                <i class="fas fa-cloud-sun mr-3 text-xl"></i>
                Go to Weather Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
