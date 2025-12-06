<x-layouts.app title="Announcements - Saint Paul Parish Church">
    <!-- Hero Section -->
    <section class="relative py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 sm:mb-6">
                    Parish Announcements
                </h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-white/80 mb-6 sm:mb-10 max-w-4xl mx-auto leading-relaxed px-2 sm:px-0">
                    Stay informed with the latest news, updates, and important information from our parish community.
                </p>
            </div>
        </div>
    </section>

    <!-- Featured Urgent Announcements -->
    @if ($featuredAnnouncements->where('category', 'urgent')->count() > 0)
        <section class="py-6 bg-red-50 border-l-4 border-red-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @foreach ($featuredAnnouncements->where('category', 'urgent') as $urgentAnnouncement)
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.598 0L3.268 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                <strong>{{ $urgentAnnouncement->title }}:</strong> {{ $urgentAnnouncement->excerpt }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Announcement Categories -->
    <section class="py-6 sm:py-8 bg-white border-b border-gray-200" x-data="{ selectedCategory: '{{ $category }}' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-2 sm:gap-3 md:gap-4">
                @foreach ($categories as $categoryKey => $categoryLabel)
                    <button
                        @click="selectedCategory = '{{ $categoryKey }}'; window.filterAnnouncements('{{ $categoryKey }}')"
                        :class="selectedCategory === '{{ $categoryKey }}' ? 'bg-primary-600 text-white' :
                            'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-3 py-2 sm:px-4 sm:py-2 md:px-6 md:py-2 rounded-full text-sm sm:text-base font-medium transition-colors duration-300 cursor-pointer">
                        {{ $categoryLabel }}
                        @if ($categoryCounts[$categoryKey] > 0)
                            <span class="ml-2 px-2 py-1 text-xs rounded-full"
                                :class="selectedCategory === '{{ $categoryKey }}' ? 'bg-primary-700 text-white' :
                                    'bg-gray-200 text-gray-600'">
                                {{ $categoryCounts[$categoryKey] }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Announcements -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Latest Updates</h2>
                <p class="text-xl text-gray-600">
                    Stay up to date with our most recent announcements and parish news
                </p>
            </div>

            <div id="announcements-container" class="space-y-8">
                @include('public.partials.announcement-cards', [
                    'announcements' => $announcements->items(),
                ])
            </div>

            <!-- Load More Button -->
            @if ($announcements->hasMorePages())
                <div class="text-center mt-12">
                    <button id="load-more-btn" data-page="{{ $announcements->currentPage() + 1 }}"
                        class="inline-flex items-center px-8 py-3 text-lg font-semibold text-primary-600 bg-white border-2 border-primary-600 rounded-lg hover:bg-primary-600 hover:text-white transition-all duration-300">
                        <span id="load-more-text">Load More Announcements</span>
                        <svg id="load-more-icon" class="w-5 h-5 ml-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <svg id="loading-spinner" class="hidden w-5 h-5 ml-2 animate-spin" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Have Questions?</h2>
                <p class="text-lg text-gray-600">
                    Our parish office is here to help with any questions about announcements or parish activities.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Phone</h3>
                    <p class="text-gray-600"> +63 907 662 0668</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Email</h3>
                    <p class="text-gray-600">parokyanisanpablo16@yahoo.com</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Office Hours</h3>
                    <p class="text-gray-600">Tue-Sat: 8:00 AM - 5:00 PM<br>Sun: 8:00 AM - 11:30 AM</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        let currentCategory = '{{ $category }}';
        let currentPage = {{ $announcements->currentPage() }};

        // Filter announcements by category
        window.filterAnnouncements = function(category) {
            currentCategory = category;
            currentPage = 1;

            fetch(`{{ route('announcements') }}?category=${category}&page=1`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('announcements-container').innerHTML = data.html;

                    const loadMoreBtn = document.getElementById('load-more-btn');
                    if (data.hasMore) {
                        loadMoreBtn.style.display = 'inline-flex';
                        loadMoreBtn.setAttribute('data-page', data.nextPage);
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                    currentPage = data.nextPage - 1;
                })
                .catch(error => console.error('Error filtering announcements:', error));
        };

        // Load more announcements
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-btn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const nextPage = parseInt(this.getAttribute('data-page'));
                    const loadingSpinner = document.getElementById('loading-spinner');
                    const loadMoreIcon = document.getElementById('load-more-icon');
                    const loadMoreText = document.getElementById('load-more-text');

                    // Show loading state
                    loadMoreIcon.classList.add('hidden');
                    loadingSpinner.classList.remove('hidden');
                    loadMoreText.textContent = 'Loading...';
                    this.disabled = true;

                    fetch(`{{ route('announcements') }}?category=${currentCategory}&page=${nextPage}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            // Append new announcements
                            const container = document.getElementById('announcements-container');
                            container.insertAdjacentHTML('beforeend', data.html);

                            if (data.hasMore) {
                                this.setAttribute('data-page', data.nextPage);
                                currentPage = data.nextPage - 1;
                            } else {
                                this.style.display = 'none';
                            }

                            // Reset button state
                            loadingSpinner.classList.add('hidden');
                            loadMoreIcon.classList.remove('hidden');
                            loadMoreText.textContent = 'Load More Announcements';
                            this.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error loading more announcements:', error);

                            // Reset button state on error
                            loadingSpinner.classList.add('hidden');
                            loadMoreIcon.classList.remove('hidden');
                            loadMoreText.textContent = 'Load More Announcements';
                            this.disabled = false;
                        });
                });
            }
        });
    </script>
</x-layouts.app>
