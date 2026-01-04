@extends('layouts.layout')

@section('title', 'Reset Password')

@section('content')
<div class="container min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md space-y-8">
        <!-- Header -->
        <div class="text-center">
            <h2 class="mt-6 text-3xl font-bold tracking-tight text-gray-900">
                Reset Password
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Masukkan password baru Anda di bawah ini
            </p>
        </div>

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="rounded-md bg-red-50 p-4">
                <div class="flex">
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">
                            Terjadi kesalahan:
                        </h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-md bg-red-50 p-4">
                <p class="text-sm font-medium text-red-800">
                    {{ session('error') }}
                </p>
            </div>
        @endif

        <!-- Form -->
        <form class="mt-8 space-y-6" method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- Hidden Fields -->
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="user_type" value="{{ $userType }}">

            <!-- Email (Read-only for confirmation) -->
            <div>
                <label for="email_display" class="block text-sm font-medium text-gray-700">
                    Email Address
                </label>
                <input
                    id="email_display"
                    type="email"
                    disabled
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 sm:text-sm px-3 py-2 border"
                    value="{{ $email }}"
                >
            </div>

            <!-- Password Input -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password Baru
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border @error('password') border-red-500 @enderror"
                    placeholder="Minimal 8 karakter"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation Input -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                    Konfirmasi Password
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2 border @error('password_confirmation') border-red-500 @enderror"
                    placeholder="Ulangi password baru Anda"
                >
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Requirements -->
            <div class="rounded-md bg-blue-50 p-4">
                <h3 class="text-sm font-medium text-blue-900 mb-2">
                    Persyaratan Password:
                </h3>
                <ul class="text-sm text-blue-700 space-y-1 list-disc pl-5">
                    <li>Minimal 8 karakter</li>
                    <li>Password confirmation harus sama dengan password</li>
                </ul>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
            >
                Reset Password
            </button>
        </form>

        <!-- Back to Login -->
        <div class="text-center">
            <p class="text-sm text-gray-600">
                <a href="{{ route('login.selection') }}" class="font-medium text-blue-600 hover:text-blue-500">
                    Kembali ke Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
