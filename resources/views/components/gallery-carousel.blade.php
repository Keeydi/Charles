@props([
    'photos' => [],
    'title' => 'Featured Photos',
    'autoplay' => true,
    'autoplayInterval' => 5000,
])

<div class="w-full bg-gray-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        @if(!empty($photos))
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-6 sm:mb-8">{{ $title }}</h2>

            <div class="relative h-48 sm:h-64 md:h-96 overflow-hidden rounded-lg shadow-2xl" x-data="carousel({
                photos: {{ json_encode($photos) }},
                autoplay: {{ $autoplay ? 'true' : 'false' }},
                autoplayInterval: {{ $autoplayInterval }},
            })"
            @keydown.left="previousPhoto()"
            @keydown.right="nextPhoto()"
            tabindex="0"
            class="focus:outline-none">

                <!-- Slides -->
                <div class="relative h-full">
                    @foreach($photos as $index => $photo)
                        <div class="absolute inset-0 transition-opacity duration-1000"
                            :class="{ 'opacity-0': current !== {{ $index }}, 'opacity-100': current === {{ $index }} }"
                            :style="{ visibility: current === {{ $index }} ? 'visible' : 'hidden' }">
                            <img src="{{ $photo['image_url'] }}"
                                alt="{{ $photo['title'] }}"
                                class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-3 sm:p-4 md:p-6 text-white">
                                <h3 class="text-lg sm:text-xl md:text-2xl font-bold mb-1 sm:mb-2 line-clamp-1 sm:line-clamp-2">{{ $photo['title'] }}</h3>
                                @if($photo['description'])
                                    <p class="text-xs sm:text-sm text-gray-200 line-clamp-1 sm:line-clamp-2">{{ $photo['description'] }}</p>
                                @endif
                                @if($photo['photographer'])
                                    <p class="text-gray-400 text-xs sm:text-sm mt-1 sm:mt-2 hidden sm:block">
                                        <span class="font-semibold">Photo by:</span> {{ $photo['photographer'] }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Navigation Buttons -->
                <button @click="previousPhoto()"
                    class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 z-10 bg-black/50 hover:bg-black/75 text-white p-1 sm:p-2 rounded-full transition-colors"
                    aria-label="Previous photo">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>

                <button @click="nextPhoto()"
                    class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 z-10 bg-black/50 hover:bg-black/75 text-white p-1 sm:p-2 rounded-full transition-colors"
                    aria-label="Next photo">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <!-- Indicators -->
                <div class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-1 sm:gap-2">
                    @foreach($photos as $index => $photo)
                        <button @click="current = {{ $index }}"
                            :class="{ 'bg-white': current === {{ $index }}, 'bg-white/50': current !== {{ $index }} }"
                            class="w-2 h-2 sm:w-3 sm:h-3 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-black"
                            :aria-label="'Go to photo ' + ({{ $index }} + 1)">
                        </button>
                    @endforeach
                </div>

                <!-- Photo Counter -->
                <div class="absolute top-2 sm:top-4 right-2 sm:right-4 z-10 bg-black/50 text-white px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm">
                    <span x-text="(current + 1) + ' / ' + photos.length"></span>
                </div>
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-lg">No featured photos available</p>
            </div>
        @endif
    </div>
</div>

<script>
function carousel({ photos, autoplay, autoplayInterval }) {
    return {
        current: 0,
        photos: photos,
        autoplayInterval: autoplayInterval,
        autoplayTimer: null,

        init() {
            if (autoplay && this.photos.length > 1) {
                this.startAutoplay();
                this.$watch('current', () => {
                    this.resetAutoplay();
                });
            }
        },

        nextPhoto() {
            this.current = (this.current + 1) % this.photos.length;
        },

        previousPhoto() {
            this.current = (this.current - 1 + this.photos.length) % this.photos.length;
        },

        startAutoplay() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
            }
            this.autoplayTimer = setInterval(() => {
                this.nextPhoto();
            }, this.autoplayInterval);
        },

        resetAutoplay() {
            if (autoplay) {
                this.startAutoplay();
            }
        },

        destroy() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
            }
        },
    };
}
</script>
