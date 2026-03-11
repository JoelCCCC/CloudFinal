<x-app-layout>
    {{-- This main div will be placed in the content area of your layout --}}
    <div class="p-4 sm:p-6 lg:p-8">
        {{-- Grid container for your budget cards --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            {{-- ========================================================== --}}
            {{--   THIS IS THE CONTENT THAT IS CURRENTLY MISSING          --}}
            {{-- ========================================================== --}}

            {{-- Check if any budgets were passed from the controller --}}
            @if(isset($budgets) && $budgets->count() > 0)
                {{-- Loop through each budget and create a clickable card --}}
                @foreach($budgets as $budget)
                    <a href="{{ route('budgets.show', $budget) }}" class="block bg-white dark:bg-slate-800 shadow-md rounded-lg p-5 text-center hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                        <h3 class="font-semibold text-lg text-gray-800 dark:text-white">{{ $budget->name }}</h3>
                    </a>
                @endforeach
            @else
                {{-- If no budgets exist, show placeholder cards --}}
                <div class="bg-white dark:bg-slate-800 shadow-md rounded-lg p-5 text-center">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">No budgets yet!</h3>
                </div>
                <div class="bg-white dark:bg-slate-800 shadow-md rounded-lg p-5 text-center opacity-50">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">Create one to get started</h3>
                </div>
            @endif

            {{-- Add New Budget Card - This should always be visible and be a link --}}
            <a href="{{ route('budgets.create') }}" class="flex items-center justify-center bg-white dark:bg-slate-800 border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-lg p-5 text-center hover:border-purple-500 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                 <div class="text-gray-400 dark:text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span class="mt-2 block text-sm font-semibold">Add New Budget</span>
                 </div>
            </a>
            
        </div>
    </div>
</x-app-layout>