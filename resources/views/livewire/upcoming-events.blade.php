<div x-data="{
    selectedCategory: 'all',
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

    <!-- Events Filter Section -->
    <section class="py-6 sm:py-8 bg-white border-b border-gray-200 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-2 sm:gap-3 md:gap-4">
                <button @click="selectedCategory = 'all'"
                    :class="selectedCategory === 'all' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                    class="px-3 py-2 sm:px-4 sm:py-2 md:px-6 md:py-2 rounded-full text-sm sm:text-base font-medium transition-colors duration-300 cursor-pointer">
                    All Events
                </button>
                <button @click="selectedCategory = 'liturgical'"
                    :class="selectedCategory === 'liturgical' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                    class="px-3 py-2 sm:px-4 sm:py-2 md:px-6 md:py-2 rounded-full text-sm sm:text-base font-medium transition-colors duration-300 cursor-pointer">
                    Liturgical
                </button>
                <button @click="selectedCategory = 'community'"
                    :class="selectedCategory === 'community' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                    class="px-3 py-2 sm:px-4 sm:py-2 md:px-6 md:py-2 rounded-full text-sm sm:text-base font-medium transition-colors duration-300 cursor-pointer">
                    Community
                </button>
                <button @click="selectedCategory = 'youth_ministry'"
                    :class="selectedCategory === 'youth_ministry' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                    class="px-3 py-2 sm:px-4 sm:py-2 md:px-6 md:py-2 rounded-full text-sm sm:text-base font-medium transition-colors duration-300 cursor-pointer">
                    Youth Ministry
                </button>
                <button @click="selectedCategory = 'special_events'"
                    :class="selectedCategory === 'special_events' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                    class="px-3 py-2 sm:px-4 sm:py-2 md:px-6 md:py-2 rounded-full text-sm sm:text-base font-medium transition-colors duration-300 cursor-pointer">
                    Special Events
                </button>
            </div>
        </div>
    </section>

    <!-- Event Details Modal -->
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

                    <button @click="closeModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 px-6 rounded-lg font-semibold cursor-pointer transition-colors duration-300">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Events Section -->
    @if ($featuredEvents->count() > 0)
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Featured Events</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredEvents as $event)
                    <div wire:key="featured-{{ $event->id }}"
                        x-show="selectedCategory === 'all' || selectedCategory === '{{ $event->category }}'"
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
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center space-x-2 mb-3">
                                <span
                                    class="px-2 py-1 bg-primary-100 text-primary-700 rounded-full text-xs font-medium">Featured</span>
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
        </div>
    @endif

    <!-- Regular Events Section -->
    @if ($regularEvents->count() > 0)
        <div class="mb-12" wire:key="regular-events-{{ $eventsToShow }}">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                {{ $featuredEvents->count() > 0 ? 'Other Events' : 'Upcoming Events' }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" wire:key="events-grid-{{ $eventsToShow }}">
                @foreach ($regularEvents as $event)
                    <div wire:key="regular-{{ $event->id }}"
                        x-show="selectedCategory === 'all' || selectedCategory === '{{ $event->category }}'"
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

            <!-- Load More Button -->
            @if ($hasMoreEvents)
                <div class="mt-12 flex justify-center">
                    <button wire:click="loadMore" wire:loading.attr="disabled"
                        class="px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg transition-colors duration-300 cursor-pointer flex items-center gap-3"
                        wire:loading.class="opacity-50 cursor-not-allowed">
                        <!-- Loading Spinner -->
                        <svg wire:loading class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove>Load More Events</span>
                        <span wire:loading>Loading Events...</span>
                    </button>
                </div>
            @endif
        </div>
    @elseif($featuredEvents->count() === 0)
        <!-- No events at all -->
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="text-2xl font-bold text-gray-400 mb-4">No Upcoming Events</h3>
                <p class="text-gray-500 mb-6">There are currently no upcoming events scheduled. Please check back
                    later for new events and activities.</p>
            </div>
        </div>
    @endif
</div>

