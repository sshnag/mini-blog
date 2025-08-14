<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="MiniBlog - A simple blogging platform">

        <title>MiniBlog</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="antialiased font-sans bg-white text-gray-900">
        @livewireScripts

        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            <nav class="px-6 py-4 sticky top-0 bg-white/80 backdrop-blur-sm z-50 border-b border-gray-100">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    <a href="/" class="flex items-center space-x-2 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-indigo-600 group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">MiniBlog</span>
                    </a>

                    @if (Route::has('login'))
                        <livewire:welcome.navigation />
                    @endif
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-grow flex items-center">
                <div class="max-w-7xl mx-auto px-6 py-12 sm:py-16 lg:py-20">
                    <div class="text-center">
                        <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 text-indigo-700 text-sm font-medium mb-6">
                            <span>New: AI-powered writing suggestions</span>
                            <span class="ml-2">✨</span>
                        </div>
                        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                            Share your unique<br>perspective with the world
                        </h1>
                        <p class="mt-6 text-lg leading-8 text-gray-600 max-w-2xl mx-auto">
                            A minimalist blogging platform designed for writers who value clarity and focus.
                        </p>
                        <div class="mt-10 flex items-center justify-center gap-x-4">
                            @auth
                                <a href="{{ route('posts.index') }}" class="rounded-md bg-gray-900 px-6 py-3 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all hover:scale-[1.02]">
                                    Go to Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md bg-gray-900 px-6 py-3 text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all hover:scale-[1.02]">
                                    Start Writing Now
                                </a>
                                <a href="{{ route('register') }}" class="text-sm font-medium text-gray-900 hover:text-gray-600 flex items-center group">
                                    No account? <span class="ml-1 group-hover:translate-x-1 transition-transform">→</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </main>

            <!-- Features Section -->
            <section class="py-16 sm:py-24 lg:py-32 bg-gray-50">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="max-w-2xl mx-auto text-center">
                        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Designed for storytellers</h2>
                        <p class="mt-4 text-lg text-gray-600">
                            Everything you need to express yourself without distractions
                        </p>
                    </div>

                    <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <!-- Feature 1 -->
                        <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="w-14 h-14 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold">Distraction-free editor</h3>
                            <p class="mt-3 text-gray-600">
                                Our clean interface helps you focus on what matters most - your words. Supports markdown for effortless formatting.
                            </p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="w-14 h-14 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold">Built-in analytics</h3>
                            <p class="mt-3 text-gray-600">
                                Understand your audience with simple, actionable insights about your readers and their engagement.
                            </p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                            <div class="w-14 h-14 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-5.679 5.248 12.038 12.038 0 006.761 2.74 12.042 12.042 0 006.639-2.84m0 0a6 6 0 00-7.524 0" />
                                </svg>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold">Community features</h3>
                            <p class="mt-3 text-gray-600">
                                Connect with other writers, get feedback, and grow your audience in our supportive community.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonial Section -->
            <section class="py-16 sm:py-24">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="bg-indigo-50 rounded-2xl p-8 sm:p-12 lg:p-16">
                        <div class="max-w-3xl mx-auto text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-8 w-8 text-indigo-600 mx-auto" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                            </svg>
                            <blockquote class="mt-6 text-xl font-medium text-gray-900">
                                <p>"MiniBlog helped me focus on writing without worrying about complex setups. I published my first story in minutes."</p>
                            </blockquote>
                            <div class="mt-6">
                                <div class="font-medium">Sarah Johnson</div>
                                <div class="text-indigo-600">Writer & Blogger</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Weekly Highlights Livewire Component -->
            @livewire('posts.post-feed')

            <!-- CTA Section -->
            <section class="py-16 sm:py-24 bg-gray-900 text-white">
                <div class="max-w-7xl mx-auto px-6 text-center">
                    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Ready to start your writing journey?</h2>
                    <p class="mt-4 text-lg text-gray-300 max-w-2xl mx-auto">
                        Join thousands of writers who trust MiniBlog to share their stories.
                    </p>
                    <div class="mt-8">
                        <a href="{{ route('register') }}" class="inline-flex items-center rounded-md bg-white px-6 py-3 text-sm font-medium text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-900 transition-all hover:scale-[1.02]">
                            Create your free account
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-gray-50 border-t border-gray-200">
                <div class="max-w-7xl mx-auto px-6 py-12">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div>
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                                <span class="text-xl font-bold">MiniBlog</span>
                            </div>
                            <p class="mt-4 text-sm text-gray-600">
                                A minimalist blogging platform for focused writing and reading.
                            </p>
                        </div>
                    </div>
                    <div class="mt-12 pt-8 border-t border-gray-200 flex flex-col items-center justify-between md:flex-row">
                        <div class="text-sm text-gray-600">
                            &copy; {{ date('Y') }} MiniBlog. All rights reserved.
                        </div>
                        <div class="mt-4 md:mt-0 flex space-x-6">
                            <a href="#" class="text-gray-500 hover:text-gray-700">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
