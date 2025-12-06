<x-layouts.app title="Dashboard - Saint Paul Parish Church">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        Welcome back, {{ auth('parishioner')->user()->first_name }}!
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Manage your sacrament bookings and explore our parish services
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Quick Actions -->
        <div class="mb-8">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Book Sacrament -->
                <a href="{{ route('booking.form') }}"
                    class="bg-primary-50 hover:bg-primary-100 border border-primary-200 rounded-lg p-6 transition-colors">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Book Sacrament</h3>
                            <p class="text-sm text-gray-600">Schedule baptism, wedding, or other sacraments</p>
                        </div>
                    </div>
                </a>

                <!-- View My Bookings -->
                <a href="{{ route('my-bookings') }}"
                    class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-6 transition-colors">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">My Bookings</h3>
                            <p class="text-sm text-gray-600">View and manage your sacrament reservations</p>
                        </div>
                    </div>
                </a>

                <!-- View Merchandise -->
                <a href="{{ route('store') }}"
                    class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-6 transition-colors">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Merchandise</h3>
                            <p class="text-sm text-gray-600">Browse religious items and merchandise</p>
                        </div>
                    </div>
                </a>

                <!-- Mass Schedule -->
                <a href="{{ route('mass-schedule') }}"
                    class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-6 transition-colors">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Mass Schedule</h3>
                            <p class="text-sm text-gray-600">View weekly mass times and services</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Recent Bookings -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Recent Bookings</h3>
                    </div>
                    <div class="p-6">
                        @php
                            $recentBookings = auth('parishioner')->user()->bookings()->latest()->take(3)->get();
                        @endphp

                        @forelse($recentBookings as $booking)
                            <div
                                class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $booking->sacrament_display_name }}</p>
                                    <p class="text-sm text-gray-600">{{ $booking->requested_date->format('F j, Y') }}
                                    </p>
                                </div>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if ($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status === 'accepted') bg-green-100 text-green-800
                                    @elseif($booking->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No bookings yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by booking your first sacrament.</p>
                                <div class="mt-6">
                                    <a href="{{ route('booking.form') }}"
                                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                        Book Sacrament
                                    </a>
                                </div>
                            </div>
                        @endforelse

                        @if ($recentBookings->count() > 0)
                            <div class="mt-6">
                                <a href="{{ route('my-bookings') }}"
                                    class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                    View all bookings →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Available Merchandise Preview -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Merchandise</h3>
                    </div>
                    <div class="p-6">
                        @if ($inventory->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($inventory as $item)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div
                                            class="aspect-square bg-gradient-to-br from-primary-100 to-primary-200 rounded-lg mb-3 flex items-center justify-center overflow-hidden">
                                            @if ($item->images && is_string($item->images) && !empty($item->images))
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($item->images) }}" alt="{{ $item->name }}"
                                                    class="w-full h-full object-cover rounded-lg hover:scale-105 transition-transform duration-300"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div
                                                    class="hidden flex-col items-center justify-center text-primary-700 h-full">
                                                    <svg class="w-12 h-12 mb-2 opacity-60" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                                    </svg>
                                                    <span
                                                        class="text-xs font-medium">{{ Str::limit($item->name, 12) }}</span>
                                                </div>
                                            @else
                                                <div
                                                    class="flex flex-col items-center justify-center text-primary-700 h-full">
                                                    <svg class="w-12 h-12 mb-2 opacity-60" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                                    </svg>
                                                    <span
                                                        class="text-xs font-medium">{{ Str::limit($item->name, 12) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <h4 class="font-medium text-gray-900 text-sm">{{ $item->name }}</h4>
                                        <p class="text-sm text-gray-600 mt-1">₱{{ number_format($item->price, 2) }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            @if ($item->stock > 0)
                                                {{ $item->stock }} in stock
                                            @else
                                                Out of stock
                                            @endif
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('store') }}"
                                    class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                    View all items →
                                </a>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-500">No merchandise available at this time.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Profile Summary -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Profile</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Full Name</label>
                            <p class="text-gray-900">{{ auth('parishioner')->user()->full_name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="text-gray-900">{{ auth('parishioner')->user()->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phone</label>
                            <p class="text-gray-900">{{ auth('parishioner')->user()->phone }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <p class="text-gray-900">
                                @if (auth('parishioner')->user()->is_taga_langkaan)
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Taga Langkaan
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                        Parishioner
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('profile') }}"
                            class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                            Edit Profile
                        </a>
                    </div>
                </div>

                <!-- Mass Schedule -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">This Week's Masses</h3>
                        <a href="{{ route('mass-schedule') }}"
                            class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                            View All →
                        </a>
                    </div>
                    <div class="space-y-3">
                        @forelse($groupedSchedules as $day => $schedules)
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $day }}</p>
                                @foreach ($schedules as $schedule)
                                    <p class="text-sm text-gray-600">{{ $schedule->formatted_time }}</p>
                                @endforeach
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Schedule information will be updated soon.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Church Contact -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Parish</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="font-medium text-gray-900">Phone</p>
                            <p class="text-gray-600">{{ $churchInfo['phone'] ?? '+63 46 416 2345' }}</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Email</p>
                            <p class="text-gray-600">{{ $churchInfo['email'] ?? 'contact@saintpaulparish.ph' }}
                            </p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Address</p>
                            <p class="text-gray-600">
                                {{ $churchInfo['address'] ?? 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
