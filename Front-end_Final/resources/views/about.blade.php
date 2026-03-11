<x-app-layout>
    <div class="bg-gradient-to-b from-blue-100 to-blue-200 dark:from-slate-800 dark:to-slate-900 min-h-full">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <!-- ===== Meet Our Team Section ===== -->
            <section class="text-center">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white">Meet our team members</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">We are a passionate team of developers and designers dedicated to simplifying personal finance for everyone.</p>

<!-- The NEW Team Section with Your Images and Names -->
<div class="mt-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
    <!-- Team Member Card 1: Chanrithy Em -->
    <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-6 text-center">
        <img class="w-24 h-24 mx-auto rounded-full object-cover" src="{{ asset('images/rithy.jpg') }}" alt="Chanrithy Em">
        <h3 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">Chanrithy Em</h3>
        <p class="text-gray-500 dark:text-gray-400">Front-End Developer</p>
    </div>

    <!-- Team Member Card 2: TheanaRaksa Srorn -->
    <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-6 text-center">
        <img class="w-24 h-24 mx-auto rounded-full object-cover" src="{{ asset('images/theanaraksa.jpg') }}" alt="TheanaRaksa Srorn">
        <h3 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">TheanaRaksa Srorn</h3>
        <p class="text-gray-500 dark:text-gray-400">Back-End Developer</p>
    </div>

    <!-- Team Member Card 3: PagnaVitou Thong -->
    <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-6 text-center">
        <img class="w-24 h-24 mx-auto rounded-full object-cover" src="{{ asset('images/vitou.jpg') }}" alt="PagnaVitou Thong">
        <h3 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">PagnaVitou Thong</h3>
        <p class="text-gray-500 dark:text-gray-400">API Developer</p>
    </div>
</div>
            </section>

            <!-- ===== What Our Clients Say Section ===== -->
            <section class="mt-20 text-center">
                 <h2 class="text-3xl font-bold text-gray-800 dark:text-white">What our clients say</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">See what our clients and partners think about our service.</p>
                
                <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Testimonial Card 1 -->
                    <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-8">
                        <img class="w-20 h-20 mx-auto -mt-16 rounded-full border-4 border-white dark:border-slate-800" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=256&auto=format&fit=crop" alt="John Carter">
                        <h4 class="mt-4 font-bold text-lg text-gray-900 dark:text-white">"An amazing service"</h4>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">"Finally, a budgeting app that isn't confusing! The interface is clean, and setting up a goal for my new setup was incredibly easy."</p>
                        <div class="mt-4 border-t border-gray-200 dark:border-slate-700 pt-4">
                            <p class="font-bold text-gray-800 dark:text-white">John Carter</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Designer</p>
                        </div>
                    </div>
                     <!-- Testimonial Card 2 -->
                    <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-8">
                        <div class="w-20 h-20 mx-auto -mt-16 rounded-full border-4 border-white dark:border-slate-800 bg-gray-200 dark:bg-slate-700 flex items-center justify-center">
                            <span class="text-3xl font-bold text-gray-500 dark:text-gray-400">S</span>
                        </div>
                        <h4 class="mt-4 font-bold text-lg text-gray-900 dark:text-white">"One of a kind service"</h4>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">"The shared account feature is a game-changer. My partner and I are saving for a trip together, and Kort Jomnay keeps us both on the same page."</p>
                        <div class="mt-4 border-t border-gray-200 dark:border-slate-700 pt-4">
                            <p class="font-bold text-gray-800 dark:text-white">Sophia Moore</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Head of Design</p>
                        </div>
                    </div>
                    <!-- Testimonial Card 3 -->
                    <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-8">
                         <img class="w-20 h-20 mx-auto -mt-16 rounded-full border-4 border-white dark:border-slate-800" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=256&auto=format&fit=crop" alt="Andy Smith">
                        <h4 class="mt-4 font-bold text-lg text-gray-900 dark:text-white">"The best service"</h4>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">"As someone who loves data, the expense tracking is my favorite part. It's powerful, simple, and has genuinely helped me cut my spending."</p>
                        <div class="mt-4 border-t border-gray-200 dark:border-slate-700 pt-4">
                            <p class="font-bold text-gray-800 dark:text-white">Andy Smith</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Developer</p>
                        </div>
                    </div>
                </div>
            </section>

             <!-- ===== Get In Touch Section ===== -->
            <section class="mt-20">
                <div class="bg-white/80 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl shadow-lg p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        <!-- Left Side: Contact Info -->
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Get in touch today</h2>
                            <p class="mt-2 text-gray-600 dark:text-gray-400">We'd love to hear from you. Fill out the form or reach us directly.</p>
                            <div class="mt-8 space-y-4">
                                <p class="flex items-center text-gray-700 dark:text-gray-300">
                                    <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    contact@company.com
                                </p>
                                <p class="flex items-center text-gray-700 dark:text-gray-300">
                                    <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    (123) 456 - 789
                                </p>
                                <p class="flex items-center text-gray-700 dark:text-gray-300">
                                    <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    794 Mcallister St, San Francisco 94102
                                </p>
                            </div>
                        </div>
                        <!-- Right Side: Contact Form -->
                        <form action="#" method="POST" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <input type="text" placeholder="John Carter" class="w-full bg-gray-100 dark:bg-slate-700 border-transparent rounded-lg px-4 py-2 text-gray-900 dark:text-gray-200 focus:ring-blue-500">
                                <input type="email" placeholder="example@email.com" class="w-full bg-gray-100 dark:bg-slate-700 border-transparent rounded-lg px-4 py-2 text-gray-900 dark:text-gray-200 focus:ring-blue-500">
                            </div>
                            <input type="text" placeholder="(123) 456 - 789" class="w-full bg-gray-100 dark:bg-slate-700 border-transparent rounded-lg px-4 py-2 text-gray-900 dark:text-gray-200 focus:ring-blue-500">
                            <textarea rows="4" placeholder="Please type your message here..." class="w-full bg-gray-100 dark:bg-slate-700 border-transparent rounded-lg px-4 py-2 text-gray-900 dark:text-gray-200 focus:ring-blue-500"></textarea>
                            <button type="submit" class="w-full bg-slate-700 hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                                Send message
                            </button>
                        </form>
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>