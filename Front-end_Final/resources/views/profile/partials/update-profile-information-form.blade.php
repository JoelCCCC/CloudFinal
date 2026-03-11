<section>
    <header>
        <h2 class="text-lg font-medium text-blue-600 dark:text-blue-400">
            {{ __('Edit Profile') }}
        </h2>
    </header>
    
    <form method="post" action="{{ route('profile.update') }}" class="mt-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            <!-- Profile Picture Section -->
            <div class="flex flex-col items-center text-center">
                <div class="relative">
                    @if (Auth::user()->profile_photo_path)
                        <img class="h-24 w-24 rounded-full object-cover" src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="{{ Auth::user()->name }}">
                    @else
                        <div class="h-24 w-24 rounded-full bg-gray-200 dark:bg-slate-700 flex items-center justify-center">
                            <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                    @endif
                    <label for="profile_photo" class="absolute bottom-0 right-0 bg-blue-600 rounded-full p-1.5 text-white hover:bg-blue-700 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                        <input id="profile_photo" name="profile_photo" type="file" class="hidden">
                    </label>
                </div>
                 <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
            </div>

            <!-- Form Fields Section -->
            <div class="col-span-1 md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                 <div>
                    <x-input-label for="name" :value="__('Your Name')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                </div>
                <div>
                    <x-input-label for="username_display" :value="__('User Name')" />
                    <x-text-input id="username_display" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" disabled />
                </div>
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                </div>
                 <div>
                    <x-input-label for="password_display" :value="__('Password')" />
                    <x-text-input id="password_display" type="password" class="mt-1 block w-full" value="********" disabled />
                </div>
                <div>
                    <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
                    <x-text-input id="date_of_birth" name="date_of_birth" type="date" placeholder="mm/dd/yyyy" class="mt-1 block w-full" :value="old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d'))" />
                </div>
                <div>
                    <x-input-label for="address" :value="__('Present Address')" />
                    <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)" placeholder="e.g., San Jose, California, USA" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 mt-6 justify-end">
             <x-primary-button class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 focus:ring-blue-500 dark:focus:ring-offset-slate-800">{{ __('Save') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>