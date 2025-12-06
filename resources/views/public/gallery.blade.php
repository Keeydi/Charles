<x-layouts.app title="Gallery - Saint Paul Parish Church">
    <!-- Hero Section -->
    <section class="relative py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 sm:mb-6">
                    Parish Gallery
                </h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-white/80 mb-6 sm:mb-10 max-w-4xl mx-auto leading-relaxed px-2 sm:px-0">
                    Witness the beauty of our faith community through moments of worship, celebration, and fellowship.
                </p>
            </div>
        </div>
    </section>

    <!-- Featured Gallery Carousel Section -->
    @if (!empty($carouselPhotos))
        <x-gallery-carousel
            :photos="$carouselPhotos"
            title="Featured Moments"
            :autoplay="true"
            :autoplayInterval="6000"
        />
    @endif

    <!-- Recent Photos Section with Infinite Load -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-16">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Recent Photos</h2>
                <p class="text-base sm:text-lg md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Latest moments captured during our parish activities and celebrations
                </p>
            </div>

            <!-- Livewire Gallery Loader Component -->
            <livewire:gallery.gallery-loader />
        </div>
    </section>

    <!-- Upload Section -->
    <section class="py-12 sm:py-14 lg:py-16 bg-primary-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-4">Share Your Photos</h2>
            <p class="text-base sm:text-lg text-gray-600 mb-6 sm:mb-8 max-w-2xl mx-auto">
                Have photos from our parish events? We'd love to feature them in our gallery. Share your memories with
                our community.
            </p>
            @auth('parishioner')
                <button
                    class="inline-flex items-center px-6 py-3 text-lg font-semibold text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-colors duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    Upload Photos
                </button>
            @else
                <div class="space-y-4">
                    <p class="text-gray-600">Please sign in to upload photos</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('parishioner.login') }}"
                            class="inline-flex items-center justify-center px-6 py-3 text-lg font-semibold text-primary-600 bg-white border-2 border-primary-600 rounded-lg hover:bg-primary-600 hover:text-white transition-colors duration-300">
                            Sign In
                        </a>
                        <a href="{{ route('parishioner.register') }}"
                            class="inline-flex items-center justify-center px-6 py-3 text-lg font-semibold text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-colors duration-300">
                            Register
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </section>
</x-layouts.app>
