<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-violet-900 leading-tight uppercase tracking-wide">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-3xl border-b-4 border-violet-500">
                <div class="p-8">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-violet-100 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-bold text-violet-900">
                                {{ __("Welcome back, ") }} {{ Auth::user()->name }}!
                            </h3>
                            <p class="text-gray-500 text-sm">
                                {{ __("You're successfully logged into your secure dashboard.") }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <p class="text-gray-600 italic">
                            "This is where you can start managing your projects and viewing your latest updates."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>