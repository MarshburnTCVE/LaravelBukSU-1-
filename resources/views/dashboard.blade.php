<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-3xl font-bold mb-4">
                        Welcome, {{ Auth::user()->name }}!
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        You're successfully logged in to your dashboard.
                    </p>
                </div>
            </div>

            <!-- User Information Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-2xl font-semibold mb-6">Your Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold">Full Name</p>
                            <p class="text-lg text-gray-900 dark:text-gray-100 mt-1">
                                {{ Auth::user()->name }}
                            </p>
                        </div>

                        <!-- Username -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold">Username</p>
                            <p class="text-lg text-gray-900 dark:text-gray-100 mt-1">
                                {{ Auth::user()->username }}
                            </p>
                        </div>

                        <!-- Email -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold">Email</p>
                            <p class="text-lg text-gray-900 dark:text-gray-100 mt-1">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <!-- Status -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold">Status</p>
                            <p class="text-lg mt-1">
                                @if(Auth::user()->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full text-sm font-semibold">
                                        Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 rounded-full text-sm font-semibold">
                                        Inactive
                                    </span>
                                @endif
                            </p>
                        </div>

                        <!-- Last Login -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg md:col-span-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-semibold">Last Login</p>
                            <p class="text-lg text-gray-900 dark:text-gray-100 mt-1">
                                @if(Auth::user()->last_login)
                                    {{ Auth::user()->last_login->format('F d, Y • H:i') }}
                                @else
                                    <span class="text-gray-500">This is your first login</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
