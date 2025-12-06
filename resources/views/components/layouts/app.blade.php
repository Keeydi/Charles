<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? $churchInfo['name'] }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Livewire Styles -->
    @livewireStyles
</head>

<body class="font-sans antialiased bg-gray-50" x-data="{ mobileMenuOpen: false }">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="container-fluid mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16" @keydown.escape="mobileMenuOpen = false">
                <!-- Logo and Navigation Links -->
                <div class="flex items-center min-w-0">
                    <div class="flex-shrink-0">
                        <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3">
                            <div class="w-8 h-8 bg-primary-600 rounded-lg flex-shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <span class="hidden sm:inline text-lg sm:text-xl font-bold text-gray-900 truncate">{{ $churchInfo['name'] }}</span>
                        </a>
                    </div>

                    <!-- Primary Navigation -->
                    <div class="hidden md:ml-10 md:flex md:items-baseline md:space-x-6">
                        <a href="{{ route('home') }}"
                            class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('events') }}"
                            class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium {{ request()->routeIs('events') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                            Events
                        </a>
                        <a href="{{ route('gallery') }}"
                            class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium {{ request()->routeIs('gallery') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                            Gallery
                        </a>
                        <a href="{{ route('announcements') }}"
                            class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium {{ request()->routeIs('announcements') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                            Announcements
                        </a>


                        <!-- About & Contact Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium inline-flex items-center {{ request()->routeIs(['about', 'contact']) ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                                About & Contact
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('about') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('about') ? 'bg-gray-50 text-primary-600' : '' }}">
                                    About
                                </a>
                                <a href="{{ route('contact') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('contact') ? 'bg-gray-50 text-primary-600' : '' }}">
                                    Contact
                                </a>
                            </div>
                        </div>


                        @auth('parishioner')
                            <a href="{{ route('dashboard') }}"
                                class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                                Dashboard
                            </a>

                            <!-- Bookings Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium inline-flex items-center {{ request()->routeIs(['booking.form', 'my-bookings']) ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                                    Bookings
                                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-transition
                                    class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                    <a href="{{ route('booking.form') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('booking.form') ? 'bg-gray-50 text-primary-600' : '' }}">
                                        Book Sacrament
                                    </a>
                                    <a href="{{ route('my-bookings') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('my-bookings') ? 'bg-gray-50 text-primary-600' : '' }}">
                                        My Bookings
                                    </a>
                                </div>
                            </div>

                            <a href="{{ route('store') }}"
                                class="text-gray-900 hover:text-primary-600 px-3 py-2 text-sm font-medium {{ request()->routeIs('store') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                                Merchandise
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center">
                    @guest('parishioner')
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('parishioner.login') }}"
                                class="text-gray-700 hover:text-gray-900 px-3 py-2 text-sm font-medium">
                                Sign In
                            </a>
                            <a href="{{ route('parishioner.register') }}"
                                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                Register
                            </a>
                        </div>
                    @endguest

                    @auth('parishioner')
                        <div class="relative ml-4" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
                                <span>{{ auth('parishioner')->user()->first_name }}</span>
                                <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <div class="px-4 py-2 text-xs text-gray-500 border-b">
                                    {{ auth('parishioner')->user()->email }}
                                </div>
                                <a href="{{ route('dashboard') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Dashboard
                                </a>
                                <a href="{{ route('my-bookings') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    My Bookings
                                </a>
                                <a href="{{ route('profile') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Profile
                                </a>
                                <div class="border-t"></div>
                                <form method="POST" action="{{ route('parishioner.logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                    <!-- Mobile menu button -->
                    <div class="lg:hidden ml-4">
                        <button @click="mobileMenuOpen = !mobileMenuOpen"
                            class="text-gray-700 hover:text-gray-900 focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div x-show="mobileMenuOpen"
                @click.away="mobileMenuOpen = false"
                x-transition
                class="lg:hidden border-t border-gray-200 bg-white">
                <div class="px-3 sm:px-4 pt-2 pb-3 space-y-1">
                    <a href="{{ route('home') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        Home
                    </a>
                    <a href="{{ route('events') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        Events
                    </a>
                    <a href="{{ route('gallery') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        Gallery
                    </a>
                    <a href="{{ route('announcements') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        Announcements
                    </a>
                    <a href="{{ route('about') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        About
                    </a>
                    <a href="{{ route('mass-schedule') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        Mass Schedule
                    </a>
                    <a href="{{ route('contact') }}"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                        Contact
                    </a>

                    @auth('parishioner')
                        <div class="border-t border-gray-200 mt-2 pt-2">
                            <a href="{{ route('dashboard') }}"
                                @click="mobileMenuOpen = false"
                                class="block px-3 py-2 rounded-md text-base font-medium text-primary-600 hover:bg-blue-50 transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('booking.form') }}"
                                @click="mobileMenuOpen = false"
                                class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                                Book Sacrament
                            </a>
                            <a href="{{ route('my-bookings') }}"
                                @click="mobileMenuOpen = false"
                                class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                                My Bookings
                            </a>
                            <a href="{{ route('store') }}"
                                @click="mobileMenuOpen = false"
                                class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                                Parish Store
                            </a>
                        </div>
                    @endauth

                    @guest('parishioner')
                        <div class="border-t border-gray-200 mt-2 pt-2 space-y-2">
                            <a href="{{ route('parishioner.login') }}"
                                @click="mobileMenuOpen = false"
                                class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 hover:text-primary-600 hover:bg-gray-50 transition-colors">
                                Sign In
                            </a>
                            <a href="{{ route('parishioner.register') }}"
                                @click="mobileMenuOpen = false"
                                class="block px-3 py-2 rounded-md bg-primary-600 text-white font-medium hover:bg-primary-700 transition-colors">
                                Register
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
    <!-- Page Content -->
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="container-fluid mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Church Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">
                        {{ $churchInfo['name'] }}
                    </h3>
                    <p class="text-gray-300 mb-4">
                        {{ $churchInfo['mission'] ?: 'Join our faith community for worship, fellowship, and service to others.' }}
                    </p>
                    <div class="text-sm text-gray-400">
                        @if ($churchInfo['address'])
                            <p>{{ $churchInfo['address'] }}</p>
                        @endif
                        @if ($churchInfo['phone'])
                            <p class="mt-2">Phone: {{ $churchInfo['phone'] }}</p>
                        @endif
                        @if ($churchInfo['email'])
                            <p>Email: {{ $churchInfo['email'] }}</p>
                        @endif
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}"
                                class="text-gray-300 hover:text-white transition-colors">Home</a></li>
                        @auth('parishioner')
                            <li><a href="{{ route('dashboard') }}"
                                    class="text-gray-300 hover:text-white transition-colors">Dashboard</a></li>
                            <li><a href="{{ route('booking.form') }}"
                                    class="text-gray-300 hover:text-white transition-colors">Book Sacrament</a></li>
                            <li><a href="{{ route('my-bookings') }}"
                                    class="text-gray-300 hover:text-white transition-colors">My Bookings</a></li>
                            <li><a href="{{ route('store') }}"
                                    class="text-gray-300 hover:text-white transition-colors">Parish Store</a></li>
                        @else
                            <li><a href="{{ route('parishioner.register') }}"
                                    class="text-gray-300 hover:text-white transition-colors">Register</a></li>
                            <li><a href="{{ route('parishioner.login') }}"
                                    class="text-gray-300 hover:text-white transition-colors">Sign In</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Mass Schedule -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Mass Schedule</h3>
                    <div class="text-sm text-gray-300 space-y-1">
                        <p><strong>Tue-Sat:</strong> 4:45 PM</p>
                        <p><strong>Sunday:</strong></p>
                        <p class="ml-4">6:00 AM, 7:30 AM</p>
                        <p class="ml-4">9:00 AM, 10:30 AM</p>
                        <p class="ml-4">4:00 PM, 5:30 PM</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} {{ $churchInfo['name'] }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Livewire Scripts -->
    @livewireScripts

    <!-- Session Expiration Handling -->
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.hook('request', ({ fail }) => {
                // Check for 419 (Token Mismatch / Session Expired) status
                if (fail && fail.status === 419) {
                    // Show notification and redirect
                    showSessionExpiredNotification();

                    // Redirect to login after a short delay
                    setTimeout(() => {
                        window.location.href = '{{ route('parishioner.login') }}';
                    }, 2500);
                }
            });

            // Handle other request failures
            Livewire.hook('message.failed', (message, component) => {
                console.error('Livewire message failed:', message);
            });
        });

        // Function to show session expired notification
        function showSessionExpiredNotification() {
            // Create notification container if it doesn't exist
            let notificationContainer = document.getElementById('session-notification');
            if (!notificationContainer) {
                notificationContainer = document.createElement('div');
                notificationContainer.id = 'session-notification';
                notificationContainer.className = 'fixed top-4 right-4 z-50';
                document.body.appendChild(notificationContainer);
            }

            // Create notification element
            const notification = document.createElement('div');
            notification.className = 'bg-red-50 border border-red-200 rounded-lg shadow-lg p-4 max-w-md animate-slide-in';
            notification.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Session Expired</h3>
                        <p class="mt-1 text-sm text-red-700">Your session has expired. You will be redirected to login shortly.</p>
                    </div>
                </div>
            `;

            notificationContainer.appendChild(notification);

            // Remove notification after 2 seconds
            setTimeout(() => {
                notification.remove();
            }, 2500);
        }
    </script>

    <style>
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
    </style>
</body>

</html>
