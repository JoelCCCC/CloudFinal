<x-app-layout>
    {{-- This is the main container that fills the content area --}}
    <div class="relative h-full">

        <!-- This container makes sure the content sits ON TOP of the background -->
        <div class="relative z-10 p-4 sm:p-6 lg:p-8 space-y-6">
            <div class="text-sm text-white/80 dark:text-gray-300">
                User Account
            </div>
            
            <!-- Main Profile Card that holds all the forms -->
            <div class="bg-white/80 dark:bg-slate-900/70 backdrop-blur-xl rounded-2xl shadow-2xl p-6 sm:p-8 space-y-8">
                
                {{-- Include the partial for updating profile information --}}
                <div class="max-w-4xl mx-auto">
                    @include('profile.partials.update-profile-information-form')
                </div>

                {{-- A separator --}}
                <hr class="border-gray-300 dark:border-slate-700">

                {{-- Include the partial for updating the password --}}
                <div class="max-w-4xl mx-auto">
                     @include('profile.partials.update-password-form')
                </div>

                 {{-- A separator --}}
                <hr class="my-8 border-gray-300 dark:border-slate-700">

                 {{-- Include the partial for deleting the user account --}}
                 <div class="max-w-4xl mx-auto">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>
        </div>
    </div>
</x-app-layout>