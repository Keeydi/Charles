<x-layouts.app title="Events - Saint Paul Parish Church">
    <!-- Event Details Modal -->
    <div x-data="{
        selectedEvent: null,
        showModal: false,
        openModal(event) {
            this.selectedEvent = event;
            this.showModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.showModal = false;
            this.selectedEvent = null;
            document.body.style.overflow = 'auto';
        }
    }" @keydown.escape.window="closeModal()">

        <!-- Modal Backdrop -->
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4 cursor-pointer"
            @click="closeModal()" style="display: none;">

            <!-- Modal Content -->
            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl" @click.stop>

                <!-- Modal Header -->
                <div
                    class="sticky top-0 bg-white border-b border-gray-200 p-6 flex items-center justify-between rounded-t-2xl z-10">
                    <h2 x-text="selectedEvent?.title" class="text-2xl font-bold text-gray-900"></h2>
                    <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <!-- Event Image -->
                    <template x-if="selectedEvent?.image">
                        <div class="mb-6">
                            <img :src="selectedEvent?.image_url" :alt="selectedEvent?.title"
                                class="w-full h-64 object-cover rounded-xl">
                        </div>
                    </template>

                    <!-- Event Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Event Info -->
                        <div class="space-y-4">
                            <div class="flex items-center space-x-2">
                                <span x-text="selectedEvent?.category_label"
                                    :class="`px-3 py-1 bg-${selectedEvent?.category_color}-100 text-${selectedEvent?.category_color}-700 rounded-full text-sm font-medium`"></span>
                                <template x-if="selectedEvent?.is_featured">
                                    <span
                                        class="px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-medium">Featured</span>
                                </template>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="selectedEvent?.formatted_date"></span>
                                </div>

                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span x-text="selectedEvent?.formatted_time"></span>
                                </div>

                                <template x-if="selectedEvent?.location">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span x-text="selectedEvent?.location"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Registration Info -->
                        <div class="space-y-4">
                            <template x-if="selectedEvent?.requires_registration">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="font-semibold text-gray-900 mb-2">Registration Required</h4>
                                    <template x-if="selectedEvent?.max_participants">
                                        <p class="text-sm text-gray-600 mb-1">
                                            Max Participants: <span x-text="selectedEvent?.max_participants"></span>
                                        </p>
                                    </template>
                                    <template x-if="selectedEvent?.registration_fee">
                                        <p class="text-sm text-gray-600">
                                            Fee: <span class="font-medium">₱<span
                                                    x-text="selectedEvent?.registration_fee"></span></span>
                                        </p>
                                    </template>
                                </div>
                            </template>

                            <template x-if="!selectedEvent?.requires_registration">
                                <div class="bg-green-50 rounded-lg p-4">
                                    <h4 class="font-semibold text-green-900 mb-2">Free Event</h4>
                                    <p class="text-sm text-green-700">No registration required. All are welcome!</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Event Description -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-900 mb-3">About This Event</h4>
                        <p x-text="selectedEvent?.description" class="text-gray-600 leading-relaxed"></p>
                    </div>

                    <!-- Additional Info -->
                    <template x-if="selectedEvent?.additional_info">
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 mb-3">Additional Information</h4>
                            <p x-text="selectedEvent?.additional_info" class="text-gray-600 leading-relaxed"></p>
                        </div>
                    </template>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <template x-if="selectedEvent?.requires_registration">
                            <button
                                :class="`flex-1 bg-${selectedEvent?.category_color}-600 hover:bg-${selectedEvent?.category_color}-700 text-white py-3 px-6 rounded-lg font-semibold transition-colors duration-300`">
                                <template x-if="selectedEvent?.registration_fee">
                                    <span>Register Now (₱<span x-text="selectedEvent?.registration_fee"></span>)</span>
                                </template>
                                <template x-if="!selectedEvent?.registration_fee">
                                    <span>Register Now</span>
                                </template>
                            </button>
                        </template>

                        {{-- <template x-if="!selectedEvent?.requires_registration">
                            <button :class="`flex-1 bg-${selectedEvent?.category_color}-600 hover:bg-${selectedEvent?.category_color}-700 cursor-pointer text-white py-3 px-6 rounded-lg font-semibold transition-colors duration-300`">
                                Learn More
                            </button>
                        </template> --}}

                        <button @click="closeModal()"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 px-6 rounded-lg font-semibold cursor-pointer transition-colors duration-300">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Section -->
        <section class="relative py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                        Parish Events
                    </h1>
                    <p class="text-xl md:text-2xl text-white/80 mb-10 max-w-4xl mx-auto leading-relaxed">
                        Join us in celebrating faith, community, and fellowship through our upcoming events and
                        activities.
                    </p>
                </div>
            </div>
        </section>

        <!-- Upcoming Events Section -->
        <section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Upcoming Events</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Don't miss these wonderful opportunities to grow in faith and connect with our community
                    </p>
                </div>

                @livewire('upcoming-events')

                {{-- Old static code kept for reference --}}
                @if (false && $upcomingEvents->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @if ($featuredEvent)
                            <!-- Featured Event -->
                            <div
                                class="lg:col-span-2 bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                                @if ($featuredEvent->image)
                                    <div class="aspect-video">
                                        <img src="{{ $featuredEvent->image_url }}" alt="{{ $featuredEvent->title }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div
                                        class="aspect-video bg-gradient-to-br from-{{ $featuredEvent->category_color }}-400 to-{{ $featuredEvent->category_color }}-600 flex items-center justify-center">
                                        <svg class="w-24 h-24 text-white opacity-80" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="p-8">
                                    <div class="flex items-center space-x-4 mb-4">
                                        <span
                                            class="px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-medium">Featured</span>
                                        <span
                                            class="px-3 py-1 bg-{{ $featuredEvent->category_color }}-100 text-{{ $featuredEvent->category_color }}-700 rounded-full text-sm font-medium">{{ $featuredEvent->category_label }}</span>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $featuredEvent->title }}</h3>
                                    <p class="text-gray-600 mb-6 leading-relaxed">
                                        {{ $featuredEvent->description }}
                                    </p>
                                    <div class="flex items-center justify-between text-sm text-gray-500 mb-6">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $featuredEvent->formatted_date }}
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ $featuredEvent->formatted_time }}
                                            </div>
                                            @if ($featuredEvent->location)
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    {{ $featuredEvent->location }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <button data-event-title="{{ addslashes($featuredEvent->title) }}"
                                        data-event-description="{{ addslashes($featuredEvent->description) }}"
                                        data-event-category-label="{{ $featuredEvent->category_label }}"
                                        data-event-category-color="{{ $featuredEvent->category_color }}"
                                        data-event-formatted-date="{{ $featuredEvent->formatted_date }}"
                                        data-event-formatted-time="{{ $featuredEvent->formatted_time }}"
                                        data-event-location="{{ addslashes($featuredEvent->location ?? '') }}"
                                        data-event-is-featured="{{ $featuredEvent->is_featured ? 'true' : 'false' }}"
                                        data-event-requires-registration="{{ $featuredEvent->requires_registration ? 'true' : 'false' }}"
                                        data-event-max-participants="{{ $featuredEvent->max_participants ?? '' }}"
                                        data-event-registration-fee="{{ $featuredEvent->registration_fee ?? '' }}"
                                        data-event-additional-info="{{ addslashes($featuredEvent->additional_info ?? '') }}"
                                        data-event-image="{{ $featuredEvent->image }}"
                                        data-event-image-url="{{ $featuredEvent->image_url }}"
                                        @click="openModal({
                                title: $el.dataset.eventTitle,
                                description: $el.dataset.eventDescription,
                                category_label: $el.dataset.eventCategoryLabel,
                                category_color: $el.dataset.eventCategoryColor,
                                formatted_date: $el.dataset.eventFormattedDate,
                                formatted_time: $el.dataset.eventFormattedTime,
                                location: $el.dataset.eventLocation,
                                is_featured: $el.dataset.eventIsFeatured === 'true',
                                requires_registration: $el.dataset.eventRequiresRegistration === 'true',
                                max_participants: $el.dataset.eventMaxParticipants || null,
                                registration_fee: $el.dataset.eventRegistrationFee,
                                additional_info: $el.dataset.eventAdditionalInfo,
                                image: $el.dataset.eventImage,
                                image_url: $el.dataset.eventImageUrl
                            })"
                                        class="w-full text-white py-3 rounded-lg font-semibold transition-colors duration-300 bg-amber-600 hover:bg-amber-700 cursor-pointer">
                                        @if ($featuredEvent->requires_registration)
                                            Register Now
                                        @else
                                            Join Us
                                        @endif
                                    </button>
                                </div>
                            </div>
                        @endif

                        @foreach ($regularEvents->take(1) as $event)
                            <!-- Regular Event -->
                            <div
                                class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                                @if ($event->image)
                                    <div class="aspect-video">
                                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div
                                        class="aspect-video bg-gradient-to-br from-{{ $event->category_color }}-400 to-{{ $event->category_color }}-600 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-white opacity-80" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center space-x-2 mb-3">
                                        <span
                                            class="px-2 py-1 bg-{{ $event->category_color }}-100 text-{{ $event->category_color }}-700 rounded-full text-xs font-medium">{{ $event->category_label }}</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $event->title }}</h3>
                                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                                        {{ Str::limit($event->description, 120) }}
                                    </p>
                                    <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $event->formatted_date }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $event->formatted_time }}
                                        </div>
                                    </div>
                                    <button data-event-title="{{ addslashes($event->title) }}"
                                        data-event-description="{{ addslashes($event->description) }}"
                                        data-event-category-label="{{ $event->category_label }}"
                                        data-event-category-color="{{ $event->category_color }}"
                                        data-event-formatted-date="{{ $event->formatted_date }}"
                                        data-event-formatted-time="{{ $event->formatted_time }}"
                                        data-event-location="{{ addslashes($event->location ?? '') }}"
                                        data-event-is-featured="{{ $event->is_featured ? 'true' : 'false' }}"
                                        data-event-requires-registration="{{ $event->requires_registration ? 'true' : 'false' }}"
                                        data-event-max-participants="{{ $event->max_participants ?? '' }}"
                                        data-event-registration-fee="{{ $event->registration_fee ?? '' }}"
                                        data-event-additional-info="{{ addslashes($event->additional_info ?? '') }}"
                                        data-event-image="{{ $event->image }}"
                                        data-event-image-url="{{ $event->image_url }}"
                                        @click="openModal({
                                title: $el.dataset.eventTitle,
                                description: $el.dataset.eventDescription,
                                category_label: $el.dataset.eventCategoryLabel,
                                category_color: $el.dataset.eventCategoryColor,
                                formatted_date: $el.dataset.eventFormattedDate,
                                formatted_time: $el.dataset.eventFormattedTime,
                                location: $el.dataset.eventLocation,
                                is_featured: $el.dataset.eventIsFeatured === 'true',
                                requires_registration: $el.dataset.eventRequiresRegistration === 'true',
                                max_participants: $el.dataset.eventMaxParticipants || null,
                                registration_fee: $el.dataset.eventRegistrationFee,
                                additional_info: $el.dataset.eventAdditionalInfo,
                                image: $el.dataset.eventImage,
                                image_url: $el.dataset.eventImageUrl
                            })"
                                        class="w-full text-white py-2 rounded-lg text-sm font-semibold transition-colors duration-300 cursor-pointer bg-amber-600 hover:bg-amber-700">
                                        @if ($event->requires_registration)
                                            Register
                                        @else
                                            Join Us
                                        @endif
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- More Events Grid -->
                    @if ($regularEvents->count() > 1)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-12">
                            @foreach ($regularEvents->skip(1) as $event)
                                <div
                                    class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                                    @if ($event->image)
                                        <div class="aspect-video">
                                            <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                                class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div
                                            class="aspect-video bg-gradient-to-br from-{{ $event->category_color }}-400 to-{{ $event->category_color }}-600 flex items-center justify-center">
                                            <svg class="w-16 h-16 text-white opacity-80" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                @if ($event->category === 'community')
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                @elseif($event->category === 'special_events')
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                                @elseif($event->category === 'liturgical')
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                @endif
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="p-6">
                                        <div class="flex items-center space-x-2 mb-3">
                                            <span
                                                class="px-2 py-1 bg-{{ $event->category_color }}-100 text-{{ $event->category_color }}-700 rounded-full text-xs font-medium">{{ $event->category_label }}</span>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $event->title }}</h3>
                                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                                            {{ Str::limit($event->description, 120) }}
                                        </p>
                                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $event->formatted_date }}
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ $event->formatted_time }}
                                            </div>
                                        </div>
                                        <button data-event-title="{{ addslashes($event->title) }}"
                                            data-event-description="{{ addslashes($event->description) }}"
                                            data-event-category-label="{{ $event->category_label }}"
                                            data-event-category-color="{{ $event->category_color }}"
                                            data-event-formatted-date="{{ $event->formatted_date }}"
                                            data-event-formatted-time="{{ $event->formatted_time }}"
                                            data-event-location="{{ addslashes($event->location ?? '') }}"
                                            data-event-is-featured="{{ $event->is_featured ? 'true' : 'false' }}"
                                            data-event-requires-registration="{{ $event->requires_registration ? 'true' : 'false' }}"
                                            data-event-max-participants="{{ $event->max_participants ?? '' }}"
                                            data-event-registration-fee="{{ $event->registration_fee ?? '' }}"
                                            data-event-additional-info="{{ addslashes($event->additional_info ?? '') }}"
                                            data-event-image="{{ $event->image }}"
                                            data-event-image-url="{{ $event->image_url }}"
                                            @click="openModal({
                                title: $el.dataset.eventTitle,
                                description: $el.dataset.eventDescription,
                                category_label: $el.dataset.eventCategoryLabel,
                                category_color: $el.dataset.eventCategoryColor,
                                formatted_date: $el.dataset.eventFormattedDate,
                                formatted_time: $el.dataset.eventFormattedTime,
                                location: $el.dataset.eventLocation,
                                is_featured: $el.dataset.eventIsFeatured === 'true',
                                requires_registration: $el.dataset.eventRequiresRegistration === 'true',
                                max_participants: $el.dataset.eventMaxParticipants || null,
                                registration_fee: $el.dataset.eventRegistrationFee,
                                additional_info: $el.dataset.eventAdditionalInfo,
                                image: $el.dataset.eventImage,
                                image_url: $el.dataset.eventImageUrl
                            })"
                                            class="w-full text-white py-2 rounded-lg text-sm font-semibold transition-colors duration-300 cursor-pointer bg-amber-600 hover:bg-amber-700">
                                            @if ($event->requires_registration)
                                                @if ($event->registration_fee)
                                                    Register (₱{{ $event->registration_fee }})
                                                @else
                                                    Register
                                                @endif
                                            @else
                                                Learn more
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                {{-- @else
                    <!-- No Events Message -->
                    <div class="text-center py-16">
                        <div class="max-w-md mx-auto">
                            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-400 mb-4">No Upcoming Events</h3>
                            <p class="text-gray-500 mb-6">There are currently no upcoming events scheduled. Please
                                check back later for new events and activities.</p>
                            <a href="{{ route('contact') }}"
                                class="inline-flex items-center px-6 py-3 bg-primary-600 text-white rounded-lg font-semibold hover:bg-primary-700 transition-colors duration-300">
                                Contact Us for Information
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div> --}}
                @endif
            </div>
        </section>

<<<<<<< HEAD
        <!-- Past Events Archive -->
        <section class="py-12 sm:py-16 lg:py-20 bg-white">
=======
                <!-- Past Events Archive -->
        <section class="py-20 bg-white">
>>>>>>> 31609f42b2d82f55ac71a1fe38fe68ee11ba895e
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Past Events</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Look back at the wonderful events and celebrations we've shared as a community
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($pastEvents as $event)
                        <div
                            class="group bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer"
                                onclick="openPastEventModal({
                                title: '{{ addslashes($event->title) }}',
                                description: '{{ addslashes($event->description ?? '') }}',
                                category_label: '{{ $event->category_label }}',
                                category_color: '{{ $event->category_color }}',
                                formatted_date: '{{ $event->formatted_date }}',
                                formatted_time: '{{ $event->formatted_time }}',
                                location: '{{ addslashes($event->location ?? '') }}',
                                additional_info: '{{ addslashes($event->additional_info ?? '') }}',
                                image_url: '{{ $event->image_url ?? '' }}'
                            })">
                            @if ($event->image)
                                <div class="aspect-video overflow-hidden">
                                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                </div>
                            @else
                                <div
                                    class="aspect-video bg-gradient-to-br from-gray-400 to-gray-500 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-white opacity-80" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $event->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $event->formatted_date }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8">
                            <p class="text-gray-500">No past events to display.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Past Events Lightbox Modal -->
        <div id="pastEventModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4" onclick="closePastEventModal(event)">
            <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <div class="sticky top-0 flex items-center justify-between border-b border-gray-200 px-6 py-4 bg-white">
                    <h2 id="pastEventTitle" class="text-2xl font-bold text-gray-900"></h2>
                    <button onclick="closePastEventModal()" class="text-gray-500 hover:text-gray-700 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <!-- Image -->
                    <img id="pastEventImage" src="" alt="" class="w-full h-auto rounded-lg mb-6 object-contain">

                    <!-- Details -->
                    <div class="space-y-4">
                        <!-- Category -->
                        <div id="pastEventCategory" class="hidden">
                            <span id="pastEventCategoryBadge" class="inline-block px-3 py-1 rounded-full text-xs font-semibold"></span>
                        </div>

                        <!-- Date & Time -->
                        <div id="pastEventDateTime" class="hidden">
                            <div class="flex gap-4 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span id="pastEventDate"></span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span id="pastEventTime"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Location -->
                        <div id="pastEventLocation" class="hidden">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span id="pastEventLocationText"></span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div id="pastEventDescription" class="hidden">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">About This Event</h3>
                            <p id="pastEventDescriptionText" class="text-gray-600 leading-relaxed"></p>
                        </div>

                        <!-- Additional Info -->
                        <div id="pastEventAdditionalInfo" class="hidden">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Additional Information</h3>
                            <p id="pastEventAdditionalInfoText" class="text-gray-600 leading-relaxed"></p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 flex justify-end">
                    <button onclick="closePastEventModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-colors duration-200 font-medium">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Past Events Modal Styles & Scripts -->
        <style>
            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }

            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            #pastEventModal:not(.hidden) {
                animation: fadeIn 0.3s ease-out;
            }

            #pastEventModal:not(.hidden) .bg-white {
                animation: slideUp 0.3s ease-out;
            }
        </style>

        <script>
            function openPastEventModal(event) {
                const modal = document.getElementById('pastEventModal');

                // Set image and title
                document.getElementById('pastEventTitle').textContent = event.title;
                if (event.image_url) {
                    document.getElementById('pastEventImage').src = event.image_url;
                    document.getElementById('pastEventImage').style.display = 'block';
                } else {
                    document.getElementById('pastEventImage').style.display = 'none';
                }
                document.getElementById('pastEventImage').alt = event.title;

                // Set category
                if (event.category_label) {
                    const categoryDiv = document.getElementById('pastEventCategory');
                    const categoryBadge = document.getElementById('pastEventCategoryBadge');
                    categoryBadge.textContent = event.category_label;
                    categoryBadge.style.backgroundColor = event.category_color + '20';
                    categoryBadge.style.color = event.category_color;
                    categoryDiv.classList.remove('hidden');
                } else {
                    document.getElementById('pastEventCategory').classList.add('hidden');
                }

                // Set date and time
                if (event.formatted_date || event.formatted_time) {
                    document.getElementById('pastEventDate').textContent = event.formatted_date || '';
                    document.getElementById('pastEventTime').textContent = event.formatted_time || '';
                    document.getElementById('pastEventDateTime').classList.remove('hidden');
                } else {
                    document.getElementById('pastEventDateTime').classList.add('hidden');
                }

                // Set location
                if (event.location) {
                    document.getElementById('pastEventLocationText').textContent = event.location;
                    document.getElementById('pastEventLocation').classList.remove('hidden');
                } else {
                    document.getElementById('pastEventLocation').classList.add('hidden');
                }

                // Set description
                if (event.description) {
                    document.getElementById('pastEventDescriptionText').textContent = event.description;
                    document.getElementById('pastEventDescription').classList.remove('hidden');
                } else {
                    document.getElementById('pastEventDescription').classList.add('hidden');
                }

                // Set additional info
                if (event.additional_info) {
                    document.getElementById('pastEventAdditionalInfoText').textContent = event.additional_info;
                    document.getElementById('pastEventAdditionalInfo').classList.remove('hidden');
                } else {
                    document.getElementById('pastEventAdditionalInfo').classList.add('hidden');
                }

                // Show modal
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closePastEventModal(event) {
                if (event && event.target.id !== 'pastEventModal') {
                    return;
                }

                const modal = document.getElementById('pastEventModal');
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Close modal on Escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    const modal = document.getElementById('pastEventModal');
                    if (!modal.classList.contains('hidden')) {
                        closePastEventModal();
                    }
                }
            });
        </script>
    </div>
</x-layouts.app>
