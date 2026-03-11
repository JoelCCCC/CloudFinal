<!-- resources/views/auth/login.blade.php -->

<x-guest-layout>
    <!-- Main background container with animated blobs -->
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-blue-50 to-purple-100 p-4 relative overflow-hidden">

        <!-- Blurred background shapes -->
        <div class="absolute top-0 -left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-sky-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-0 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>

        <!-- Main "Glassmorphism" Card -->
        <div class="w-full max-w-4xl bg-white/40 backdrop-blur-lg rounded-3xl shadow-2xl p-8 z-10">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                
                <!-- Left Side: Login Form -->
                <div>
                    <!-- Session Status (for showing messages like 'password updated') -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-4">
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email"
                                class="w-full px-4 py-3 bg-sky-200/50 border-0 rounded-lg text-slate-700 placeholder:text-slate-500 focus:ring-2 focus:ring-sky-400 transition">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-6">
                            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password"
                                class="w-full px-4 py-3 bg-sky-200/50 border-0 rounded-lg text-slate-700 placeholder:text-slate-500 focus:ring-2 focus:ring-sky-400 transition">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Sign In Button -->
                        <button type="submit" class="w-full py-3 px-4 bg-slate-600 text-white font-bold rounded-lg hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition">
                            Sign in
                        </button>
                    </form>

                    <div class="text-sm text-gray-700 mt-6 space-y-2">
                        <p class="text-center">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="font-medium text-sky-600 hover:text-sky-500">
                                Sign up
                            </a>
                        </p>
                        @if (Route::has('password.request'))
                            <p class="text-center">
                                <a href="{{ route('password.request') }}" class="font-medium text-sky-600 hover:text-sky-500">
                                    Forgot your password?
                                </a>
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Right Side: Welcome Message and Illustration -->
                <div class="hidden md:flex flex-col items-center justify-center text-center relative">
                    <!-- Decorative Circles -->
                    <div class="absolute top-5 right-2 w-8 h-8 bg-blue-500 rounded-full"></div>
                    <div class="absolute top-20 -left-4 w-5 h-5 bg-teal-400 rounded-full"></div>
                    <div class="absolute top-1/3 right-1/4 w-10 h-10 bg-red-400 rounded-full"></div>
                    <div class="absolute bottom-1/4 -right-2 w-4 h-4 bg-sky-400 rounded-full"></div>
                    <div class="absolute bottom-5 left-10 w-7 h-7 bg-amber-400 rounded-full"></div>

                    <h2 class="text-3xl font-bold text-slate-700 tracking-widest leading-relaxed">
                        WELCOME BACK TO <br> KORT JOMNAY
                    </h2>
                    
                    <div class="mt-8 bg-white rounded-full w-52 h-52 flex items-center justify-center shadow-lg">
                        <div class="w-28 h-56 border-4 border-slate-800 rounded-3xl flex items-center justify-center bg-gray-200">
                             <!-- Simple SVG icon -->
                             <svg class="w-16 h-16 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14v7m-4-5h8"></path></svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>