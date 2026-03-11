<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Expense Tracker - Your Financial Partner</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white">

    <div class="container mx-auto px-6">

        <!-- Header/Navigation -->
        <header class="py-6 flex justify-between items-center">
            <div>
                <a href="/" class="text-2xl font-bold text-gray-800">Kort Jomnay</a>
            </div>
            <nav class="flex items-center space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-blue-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 px-4 py-2 border border-gray-300 rounded-full text-gray-700 hover:bg-gray-100 transition">Sign Up</a>
                        @endif
                    @endauth
                @endif
            </nav>
        </header>

        <main>

            <!-- Hero Section -->
            <section class="py-20">
                <div class="grid md:grid-cols-2 gap-10 items-center">
                    <div class="text-left">
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 leading-tight">
                            Take Control of <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-purple-500">Your Finances, Together.</span>
                        </h1>
                        <p class="mt-6 text-lg text-gray-600">
                            Stop wondering where your money goes. Kort Jomnay is a simple, secure platform designed to help you track expenses, create smart budgets, and save for your biggest goals—whether you're managing money on your own or with a partner.
                        </p>
                        <a href="{{ route('register') }}" class="mt-8 inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>
                    <div>
                        <!-- You can replace this with your actual illustration SVG or image -->
                        <img src="https://png.pngtree.com/png-clipart/20220404/original/pngtree-business-data-analysis-concept-with-businesspeople-team-working-on-graph-screen-png-image_7516382.png" alt="Illustration of people analyzing charts on a dashboard" class="w-full h-auto">
                    </div>
                </div>
            </section>

            <!-- About Us Section -->
            <section class="py-20">
                <div class="bg-blue-50/50 rounded-3xl p-10 md:p-16">
                    <div class="grid md:grid-cols-2 gap-10 items-center">
                        <div>
                             <!-- You can replace this with your actual illustration SVG or image -->
                            <img src="https://png.pngtree.com/png-vector/20240320/ourmid/pngtree-developing-team-working-on-website-png-image_12013492.png" alt="Illustration of a team working on a website design" class="w-full h-auto">
                        </div>
                        <div class="text-left">
                            <h2 class="text-3xl font-bold text-blue-800">About Our Website</h2>
                            <p class="mt-4 text-gray-600">
                                We believe that financial clarity leads to a better life. Kort Jomnay was built to cut through the complexity of personal finance. Our intuitive tools provide a clear picture of your spending and saving habits, empowering you to make confident decisions and turn your financial dreams into reality.                            
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Services Section -->
            <section class="py-20 text-center">
                <h2 class="text-3xl font-bold text-blue-800">Our Services</h2>
                <div class="mt-12 grid gap-8 max-w-4xl mx-auto">

                    <!-- Service 1: Goal Saving -->
                    <div class="bg-purple-50/40 text-left rounded-3xl p-8">
                        <h3 class="text-2xl font-bold text-purple-800">Goal Saving</h3>
                        <p class="mt-3 text-gray-600">
                            From a dream vacation to a down payment on a house, achieving your goals starts with a plan. Set specific savings targets, track your progress in real-time, and watch your ambitions get closer with every deposit.                        </p>
                        <a href="#" class="mt-6 inline-flex items-center px-5 py-2 border border-purple-300 text-purple-700 font-semibold rounded-full hover:bg-purple-100 transition">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>

                    <!-- Service 2: Income & Expense Tracking -->
                    <div class="bg-sky-50/60 text-left rounded-3xl p-8">
                        <h3 class="text-2xl font-bold text-sky-800">Income & Expense Tracking</h3>
                        <p class="mt-3 text-gray-600">
                            Effortlessly log your daily spending and income to see exactly where your money is going. Identify spending patterns, cut back on unnecessary costs, and gain the insight you need to stay on budget and ahead of your bills.
                        </p>
                         <a href="#" class="mt-6 inline-flex items-center px-5 py-2 border border-sky-300 text-sky-700 font-semibold rounded-full hover:bg-sky-100 transition">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>

                     <!-- Service 3: Collaborative Budgeting -->
                    <div class="bg-pink-50/50 text-left rounded-3xl p-8">
                        <h3 class="text-2xl font-bold text-pink-800">Collaborative Budgeting</h3>
                        <p class="mt-3 text-gray-600">
                            Managing money with a partner has never been easier. Our shared account feature allows you and another person to set joint goals, track shared expenses, and see real-time updates on your collective financial journey.                        
                            </p>
                        <a href="#" class="mt-6 inline-flex items-center px-5 py-2 border border-pink-300 text-pink-700 font-semibold rounded-full hover:bg-pink-100 transition">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>

                </div>
            </section>

        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 mt-20">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center text-gray-400">
            <p>Kort Jomnay</p>
            <p>Kort Jomnay, {{ date('Y') }} © All Rights Reserved</p>
        </div>
    </footer>

</body>
</html>