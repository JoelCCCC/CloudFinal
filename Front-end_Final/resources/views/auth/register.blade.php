<!-- resources/views/auth/register.blade.php -->

<x-guest-layout>
    <!-- Main container that fills the screen and creates the two-column grid -->
    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

        <!-- Left Column: Visuals and Branding -->
        <div class="relative flex flex-col items-center justify-center bg-gradient-to-br from-blue-300 via-purple-300 to-pink-400 p-8 md:p-12 text-center text-slate-800">
            
            <!-- Decorative Circles (positioned relative to this column) -->
            <div class="absolute top-10 left-10 w-16 h-16 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
            <div class="absolute top-1/4 right-10 w-24 h-24 bg-teal-300 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
            <div class="absolute bottom-1/4 left-20 w-32 h-32 bg-red-400 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
            <div class="absolute bottom-10 right-20 w-20 h-20 bg-amber-300 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>

            <!-- Content within the left column -->
            <div class="z-10">
                <h1 class="text-4xl md:text-5xl font-bold tracking-wider leading-relaxed">
                    TO<br>KORT<br>JOMNAY
                </h1>

                <div class="mt-8 bg-white/30 backdrop-blur-md rounded-full w-48 h-48 flex items-center justify-center shadow-lg">
                    <div class="w-24 h-48 border-4 border-slate-700 rounded-2xl flex items-center justify-center bg-gray-100/80">
                         <!-- Simple User Icon SVG -->
                         <svg class="w-16 h-16 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Registration Form -->
        <div class="bg-white flex flex-col justify-center p-8 md:p-12">
            <div class="w-full max-w-md mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Your Account</h2>
                <p class="text-gray-600 mb-8">Let's get you started!</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Name"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Email"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Password"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    
                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start mb-6">
                        <input id="terms" type="checkbox" name="terms" required class="w-4 h-4 mt-1 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500">
                        <label for="terms" class="ml-3 text-sm text-gray-600">By creating an account you agree to our <a href="#" class="font-bold text-gray-800 hover:underline">Term and Conditions.</a></label>
                    </div>
                    
                    <!-- Sign Up Button -->
                    <div>
                        <button type="submit" class="w-full py-3 px-4 bg-slate-800 text-white font-bold rounded-lg hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition">
                            Sign up
                        </button>
                    </div>
                </form>

                <p class="text-center text-sm text-gray-600 mt-8">
                    Have an account?
                    <a href="{{ route('login') }}" class="font-bold text-slate-800 hover:text-slate-600">
                        Sign In
                    </a>
                </p>
            </div>
        </div>

    </div>
</x-guest-layout>