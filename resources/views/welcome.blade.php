<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="MiniBlog - A simple blogging platform">

        <title>MiniBlog</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            <nav class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-indigo-600 dark:text-indigo-400">
                            <path d="M19.5 21a3 3 0 003-3v-4.5a3 3 0 00-3-3h-15a3 3 0 00-3 3V18a3 3 0 003 3h15zM1.5 10.146V6a3 3 0 013-3h5.379a2.25 2.25 0 011.59.659l2.122 2.121c.14.141.331.22.53.22H19.5a3 3 0 013 3v1.146A4.483 4.483 0 0019.5 9h-15a4.483 4.483 0 00-3 1.146z" />
                        </svg>
                        <span class="text-xl font-semibold">MiniBlog</span>
                    </div>

                    @if (Route::has('login'))
                        <livewire:welcome.navigation />
                    @endif
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-grow flex items-center">
                <div class="max-w-7xl mx-auto px-6 py-12 sm:py-16 lg:py-20">
                    <div class="text-center">
                        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                            Share your thoughts with the world
                        </h1>
                        <p class="mt-6 text-lg leading-8 text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                            A minimalist blogging platform for focused writing and reading.
                            Join our community of writers and readers today.
                        </p>
                        <div class="mt-10 flex items-center justify-center gap-x-6">
                            @auth
                                <a href="{{ route('posts.index') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                    Go to Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                    Sign in
                                </a>
                                <a href="{{ route('register') }}" class="text-sm font-semibold leading-6 text-gray-900 dark:text-gray-100 hover:text-indigo-600 dark:hover:text-indigo-400">
                                    Register <span aria-hidden="true">→</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </main>

            <!-- Features Section -->
            <section class="bg-white dark:bg-gray-800 py-16 sm:py-24 lg:py-32 border-t border-gray-200 dark:border-gray-800">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="max-w-2xl mx-auto text-center">
                        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Simple yet powerful</h2>
                        <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                            Everything you need to start blogging without distractions
                        </p>
                    </div>

                    <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <!-- Feature 1 -->
                        <div class="rounded-xl p-6 bg-gray-50 dark:bg-gray-700/50">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold">Clean Writing Interface</h3>
                            <p class="mt-2 text-gray-600 dark:text-gray-400">
                                Focus on your writing with our distraction-free editor that supports markdown formatting.
                            </p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="rounded-xl p-6 bg-gray-50 dark:bg-gray-700/50">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold">Engage with Community</h3>
                            <p class="mt-2 text-gray-600 dark:text-gray-400">
                                Connect with readers through comments and reactions on your posts.
                            </p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="rounded-xl p-6 bg-gray-50 dark:bg-gray-700/50">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold">Lightning Fast</h3>
                            <p class="mt-2 text-gray-600 dark:text-gray-400">
                                Built with Laravel and Livewire for a snappy experience that keeps readers engaged.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-gray-100 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-800">
                <div class="max-w-7xl mx-auto px-6 py-8">
                    <div class="flex flex-col items-center justify-between md:flex-row">
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-indigo-600 dark:text-indigo-400">
                                <path d="M19.5 21a3 3 0 003-3v-4.5a3 3 0 00-3-3h-15a3 3 0 00-3 3V18a3 3 0 003 3h15zM1.5 10.146V6a3 3 0 013-3h5.379a2.25 2.25 0 011.59.659l2.122 2.121c.14.141.331.22.53.22H19.5a3 3 0 013 3v1.146A4.483 4.483 0 0019.5 9h-15a4.483 4.483 0 00-3 1.146z" />
                            </svg>
                            <span class="text-lg font-semibold">MiniBlog</span>
                        </div>
                        <div class="mt-4 md:mt-0 text-sm text-gray-600 dark:text-gray-400">
                            &copy; {{ date('Y') }} MiniBlog. All rights reserved.
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
