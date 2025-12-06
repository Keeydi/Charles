<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="bg-white shadow-2xl rounded-2xl sm:rounded-3xl overflow-hidden mb-6 sm:mb-8">
            <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 text-white">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 sm:gap-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">My Bookings</h1>
                        <p class="text-primary-100 mt-2 text-sm sm:text-base">View and manage your sacrament bookings</p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-xs sm:text-sm text-primary-200">Total Bookings</p>
                        <p class="text-xl sm:text-2xl font-bold">{{ $statusCounts['all'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Status Tabs -->
            <div class="bg-gray-50 px-4 sm:px-6 lg:px-8 py-4 sm:py-5 overflow-x-auto">
                <div class="flex gap-2 sm:gap-3 min-w-min sm:min-w-0 sm:flex-wrap">
                    <button wire:click="$set('selectedStatus', 'all')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap flex-shrink-0 {{ $selectedStatus === 'all' ? 'bg-primary-100 text-primary-800 border-2 border-primary-300' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-gray-300' }}">
                        All ({{ $statusCounts['all'] }})
                    </button>
                    <button wire:click="$set('selectedStatus', 'pending')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap flex-shrink-0 {{ $selectedStatus === 'pending' ? 'bg-yellow-100 text-yellow-800 border-2 border-yellow-300' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-gray-300' }}">
                        Pending
                    </button>
                    <button wire:click="$set('selectedStatus', 'accepted')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap flex-shrink-0 {{ $selectedStatus === 'accepted' ? 'bg-blue-100 text-blue-800 border-2 border-blue-300' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-gray-300' }}">
                        Accepted
                    </button>
                    <button wire:click="$set('selectedStatus', 'completed')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap flex-shrink-0 {{ $selectedStatus === 'completed' ? 'bg-green-100 text-green-800 border-2 border-green-300' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-gray-300' }}">
                        Completed
                    </button>
                    <button wire:click="$set('selectedStatus', 'cancelled')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap flex-shrink-0 {{ $selectedStatus === 'cancelled' ? 'bg-gray-100 text-gray-800 border-2 border-gray-300' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-gray-300' }}">
                        Cancelled
                    </button>
                    <button wire:click="$set('selectedStatus', 'rejected')"
                            class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 whitespace-nowrap flex-shrink-0 {{ $selectedStatus === 'rejected' ? 'bg-red-100 text-red-800 border-2 border-red-300' : 'bg-white text-gray-600 border-2 border-gray-200 hover:border-gray-300' }}">
                        Rejected
                    </button>
                </div>
            </div>

            <!-- Search -->
            <div class="px-4 sm:px-6 lg:px-8 py-4 sm:py-6 border-b border-gray-200">
                <div class="relative">
                    <input type="text" wire:model.live="search"
                           placeholder="Search by sacrament type, child name, bride/groom name..."
                           class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200">
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="ml-3 text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="ml-3 text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Bookings List -->
        <div class="space-y-6">
            @forelse ($bookings as $booking)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">{{ $booking->sacramentConfig->display_name ?? 'Sacrament' }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Booking ID: #{{ $booking->id }}</p>
                            </div>
                            <div class="flex flex-col gap-2 items-end">
                                @if ($booking->cancellation_status === null)
                                    <span class="px-3 py-1 rounded-full text-sm font-medium border {{ $this->getStatusBadgeClass($booking->status) }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                @endif

                                @if($booking->cancellation_status)
                                    @php
                                        [$badgeClass, $statusText] = $this->getCancellationStatusBadge($booking->cancellation_status);
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-sm font-medium border {{ $badgeClass }}">
                                        @if ($booking->cancellation_status === 'pending')
                                            {{ $statusText }} Requested
                                        @elseif ($booking->cancellation_status === 'approved')
                                            {{ $statusText }} Cancellation
                                        @elseif ($booking->cancellation_status === 'rejected')
                                            {{ $statusText }} Cancellation
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">
                                    {{ Carbon\Carbon::parse($booking->requested_date)->format('M d, Y') }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">{{ $booking->time_slot ?: 'TBD' }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span class="text-sm text-gray-600">{{ $booking->number_of_people }} {{ Str::plural('person', $booking->number_of_people) }}</span>
                            </div>
                        </div>

                        <!-- Sacrament-specific info -->
                        @if($booking->sacrament_specific_data)
                            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                @if(isset($booking->sacrament_specific_data['child_name']))
                                    <p class="text-sm text-gray-700"><strong>Child:</strong> {{ $booking->sacrament_specific_data['child_name'] }}</p>
                                @endif
                                @if(isset($booking->sacrament_specific_data['bride_name']) || isset($booking->sacrament_specific_data['groom_name']))
                                    <div class="flex flex-wrap gap-4">
                                        @if(isset($booking->sacrament_specific_data['bride_name']))
                                            <p class="text-sm text-gray-700"><strong>Bride:</strong> {{ $booking->sacrament_specific_data['bride_name'] }}</p>
                                        @endif
                                        @if(isset($booking->sacrament_specific_data['groom_name']))
                                            <p class="text-sm text-gray-700"><strong>Groom:</strong> {{ $booking->sacrament_specific_data['groom_name'] }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Amount -->
                        @if($booking->amount)
                            <div class="mb-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                    ₱{{ number_format($booking->amount, 2) }}
                                </span>
                                <span class="ml-2 text-sm text-gray-600">
                                    Payment: {{ ucfirst($booking->payment_status) }}
                                </span>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap gap-3">
                            <button wire:click="showDetails({{ $booking->id }})"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                View Details
                            </button>

                            @if($booking->canRequestCancellation())
                                <button wire:click="openCancellationModal({{ $booking->id }})"
                                        class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Request Cancellation
                                </button>
                            @endif
                        </div>

                        <!-- Created Date -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-xs text-gray-500">
                                Submitted on {{ $booking->created_at->format('M d, Y') }} at {{ $booking->created_at->format('g:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No bookings found</h3>
                    <p class="text-gray-500 mb-6">You haven't made any sacrament bookings yet.</p>
                    <a href="{{ route('booking.form') }}"
                       class="inline-flex items-center px-6 py-3 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Book a Sacrament
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    <!-- Booking Details Modal -->
    @if($showBookingDetails && $selectedBooking)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-white">Booking Details</h2>
                    <button wire:click="closeDetails" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
                        <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <p><strong>Sacrament:</strong> {{ $selectedBooking->sacramentConfig->display_name ?? 'Sacrament' }}</p>
                                <p><strong>Status:</strong>
                                    <span class="px-2 py-1 rounded text-xs font-medium {{ $this->getStatusBadgeClass($selectedBooking->status) }}">
                                        {{ ucfirst($selectedBooking->status) }}
                                    </span>
                                </p>
                                <p><strong>Date:</strong> {{ Carbon\Carbon::parse($selectedBooking->requested_date)->format('M d, Y') }}</p>
                                <p><strong>Time:</strong> {{ $selectedBooking->time_slot ?: 'To be determined' }}</p>
                                <p><strong>Number of People:</strong> {{ $selectedBooking->number_of_people }}</p>
                                @if($selectedBooking->amount)
                                    <p><strong>Amount:</strong> ₱{{ number_format($selectedBooking->amount, 2) }}</p>
                                @endif
                            </div>
                            @if($selectedBooking->notes)
                                <div class="pt-2 border-t border-gray-200">
                                    <p><strong>Notes:</strong> {{ $selectedBooking->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Sacrament Specific Data -->
                    @if($selectedBooking->sacrament_specific_data)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Specific Information</h3>
                            <div class="bg-blue-50 rounded-lg p-4 space-y-2">
                                @if(is_array($selectedBooking->sacrament_specific_data))
                                    @switch($selectedBooking->sacrament_type)
                                        @case('binyag')
                                            @if(isset($selectedBooking->sacrament_specific_data['child_name']))
                                                <p><strong>Child Name:</strong> {{ $selectedBooking->sacrament_specific_data['child_name'] }}</p>
                                            @endif
                                            @if(isset($selectedBooking->sacrament_specific_data['birth_date']))
                                                <p><strong>Birth Date:</strong> {{ $selectedBooking->sacrament_specific_data['birth_date'] }}</p>
                                            @endif
                                            @if(isset($selectedBooking->sacrament_specific_data['godparents']))
                                                <div class="pt-2 border-t border-blue-200">
                                                    <p class="font-semibold text-gray-900 mb-2">Godparents:</p>
                                                    <div class="space-y-2">
                                                        @php
                                                            $godparentsText = $selectedBooking->sacrament_specific_data['godparents'];
                                                            $godparentsList = array_filter(
                                                                array_map('trim', explode("\n", $godparentsText)),
                                                                fn($item) => !empty($item)
                                                            );
                                                        @endphp
                                                        @if(count($godparentsList) > 0)
                                                            @foreach($godparentsList as $godparent)
                                                                <div class="p-2 bg-white rounded border border-blue-100">
                                                                    <p class="text-sm text-gray-700">{{ $godparent }}</p>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div class="p-2 bg-white rounded border border-blue-100">
                                                                <p class="text-sm text-gray-700">{{ $godparentsText }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            @break

                                        @case('wedding')
                                            @if(isset($selectedBooking->sacrament_specific_data['bride_name']))
                                                <p><strong>Bride Name:</strong> {{ $selectedBooking->sacrament_specific_data['bride_name'] }}</p>
                                            @endif
                                            @if(isset($selectedBooking->sacrament_specific_data['groom_name']))
                                                <p><strong>Groom Name:</strong> {{ $selectedBooking->sacrament_specific_data['groom_name'] }}</p>
                                            @endif
                                            @if(isset($selectedBooking->sacrament_specific_data['sponsors']))
                                                <div class="pt-2 border-t border-blue-200">
                                                    <p class="font-semibold text-gray-900 mb-2">Wedding Sponsors:</p>
                                                    <div class="space-y-2">
                                                        @php
                                                            $sponsorsText = $selectedBooking->sacrament_specific_data['sponsors'];
                                                            $sponsorsList = array_filter(
                                                                array_map('trim', explode("\n", $sponsorsText)),
                                                                fn($item) => !empty($item)
                                                            );
                                                        @endphp
                                                        @if(count($sponsorsList) > 0)
                                                            @foreach($sponsorsList as $sponsor)
                                                                <div class="p-2 bg-white rounded border border-blue-100">
                                                                    <p class="text-sm text-gray-700">{{ $sponsor }}</p>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div class="p-2 bg-white rounded border border-blue-100">
                                                                <p class="text-sm text-gray-700">{{ $sponsorsText }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                            @break

                                        @default
                                            @foreach($selectedBooking->sacrament_specific_data as $key => $value)
                                                @if(!is_array($value) && !is_object($value) && !empty($value))
                                                    <p><strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</p>
                                                @endif
                                            @endforeach
                                    @endswitch
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Sponsors -->
                    @php
                        $sponsors = is_array($selectedBooking->sponsors) ? $selectedBooking->sponsors :
                                 (is_string($selectedBooking->sponsors) ? json_decode($selectedBooking->sponsors, true) : []);
                    @endphp
                    @if(!empty($sponsors))
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Sponsors/Godparents</h3>
                            <div class="bg-purple-50 rounded-lg p-4">
                                @foreach($sponsors as $sponsor)
                                    @if(is_array($sponsor) && !empty($sponsor['name']))
                                        <div class="mb-2 p-2 bg-white rounded border">
                                            <p class="font-medium">{{ $sponsor['name'] }}</p>
                                            @if(!empty($sponsor['relationship']))
                                                <p class="text-sm text-gray-600">{{ $sponsor['relationship'] }}</p>
                                            @endif
                                            @if(!empty($sponsor['contact']))
                                                <p class="text-sm text-gray-600">{{ $sponsor['contact'] }}</p>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Uploaded Documents -->
                    @if($selectedBooking->requirements_uploaded && count($selectedBooking->requirements_uploaded) > 0)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Uploaded Documents</h3>
                            <div class="bg-green-50 rounded-lg p-4 space-y-2">
                                @foreach($selectedBooking->requirements_uploaded as $filename)
                                    <div class="flex items-center justify-between p-2 bg-white rounded border">
                                        <span class="text-sm">{{ basename($filename) }}</span>
                                        <button wire:click="downloadDocument('{{ $filename }}')"
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                            Download
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Timestamps -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Timestamps</h3>
                        <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
                            <p><strong>Submitted:</strong> {{ $selectedBooking->created_at->format('M d, Y g:i A') }}</p>
                            <p><strong>Last Updated:</strong> {{ $selectedBooking->updated_at->format('M d, Y g:i A') }}</p>
                            @if($selectedBooking->cancelled_at)
                                <p><strong>Cancelled:</strong> {{ Carbon\Carbon::parse($selectedBooking->cancelled_at)->format('M d, Y g:i A') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-gray-50 px-6 py-4 flex justify-between">
                    <button wire:click="downloadReceipt({{ $selectedBooking->id }})"
                            class="inline-flex items-center px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Receipt
                    </button>
                    <button wire:click="closeDetails"
                            class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Cancellation Request Modal -->
    @if($showCancellationModal && $bookingToCancel)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full">
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-white">Request Cancellation</h2>
                    <button wire:click="closeCancellationModal" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6">
                    <!-- Booking Information -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">Sacrament Type</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $bookingToCancel->sacramentConfig->display_name ?? 'Sacrament' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">Booking Date</p>
                                <p class="text-lg font-semibold text-gray-900">{{ Carbon\Carbon::parse($bookingToCancel->requested_date)->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">Booking ID</p>
                                <p class="text-lg font-semibold text-gray-900">#{{ $bookingToCancel->id }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase">Current Status</p>
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium border {{ $this->getStatusBadgeClass($bookingToCancel->status) }}">
                                    {{ ucfirst($bookingToCancel->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Warning Message -->
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-orange-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0h0m-6-4h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Submit for Review</p>
                                <p class="text-sm text-orange-700 mt-1">Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Cancellation Reason Form -->
                    <form wire:submit.prevent="submitCancellationRequest">
                        <div class="mb-6">
                            <label for="cancellationReason" class="block text-sm font-semibold text-gray-900 mb-2">
                                Reason for Cancellation
                                <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                wire:model.live="cancellationReason"
                                id="cancellationReason"
                                rows="5"
                                placeholder="Please provide a detailed reason for your cancellation request (minimum 10 characters)"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 transition-all duration-200 resize-none">
                            </textarea>

                            @error('cancellationReason')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-2 flex justify-between items-center">
                                <p class="text-xs text-gray-500">
                                    Character count: <span id="charCount">{{ strlen($cancellationReason) }}</span> / 500
                                </p>
                                @if(strlen($cancellationReason) < 10 && strlen($cancellationReason) > 0)
                                    <p class="text-xs text-orange-600">Minimum 10 characters required</p>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 justify-end">
                            <button type="button"
                                    wire:click="closeCancellationModal"
                                    class="px-6 py-2 border-2 border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                    :disabled="strlen($cancellationReason) < 10"
                                    class="px-6 py-2 bg-orange-600 text-white font-medium rounded-lg hover:bg-orange-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                Submit Cancellation Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
