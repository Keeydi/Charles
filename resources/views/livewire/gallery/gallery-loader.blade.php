<div class="space-y-8">
    <!-- Filter Buttons -->
    <div class="flex flex-wrap gap-3 justify-center">
        <button
            wire:click="updateCategory(null)"
            @class([
                'px-6 py-2 rounded-full font-semibold transition-all duration-200',
                'bg-primary-600 text-white' => $category === null,
                'bg-gray-200 text-gray-700 hover:bg-gray-300' => $category !== null,
            ])
        >
            All Photos
        </button>

        @foreach(['masses_liturgy' => 'Masses & Liturgy', 'events_celebrations' => 'Events & Celebrations', 'community_service' => 'Community Service', 'church_facilities' => 'Church Facilities', 'sacraments' => 'Sacraments', 'youth_ministry' => 'Youth Ministry'] as $cat => $label)
            <button
                wire:click="updateCategory('{{ $cat }}')"
                @class([
                    'px-6 py-2 rounded-full font-semibold transition-all duration-200',
                    'bg-primary-600 text-white' => $category === $cat,
                    'bg-gray-200 text-gray-700 hover:bg-gray-300' => $category !== $cat,
                ])
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($galleries as $gallery)
            <div class="group rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 cursor-pointer bg-white" onclick="openGalleryModal({{ json_encode($gallery) }})">
                <!-- Image Container -->
                <div class="relative overflow-hidden bg-gray-200 aspect-square">
                    <img
                        src="{{ $gallery['image_url'] }}"
                        alt="{{ $gallery['title'] }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                        onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'400\'%3E%3Crect fill=\'%23ddd\' width=\'400\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'18\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\'%3EImage not found%3C/text%3E%3C/svg%3E';"
                    />

                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors duration-300 flex items-end p-4">
                        <div class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <h3 class="font-semibold text-lg mb-1">{{ $gallery['title'] }}</h3>
                            @if($gallery['photographer'])
                                <p class="text-sm text-gray-300">by {{ $gallery['photographer'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-3">
                    @if($gallery['category'])
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-2"
                            style="background-color: {{ $gallery['category_color'] }}20; color: {{ $gallery['category_color'] }};">
                            {{ $gallery['category_label'] }}
                        </span>
                    @endif
                    @if($gallery['photo_date'])
                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($gallery['photo_date'])->format('M d, Y') }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No photos found in this category.</p>
            </div>
        @endforelse
    </div>

    <!-- Gallery Modal Lightbox -->
    <div id="galleryModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4" onclick="closeGalleryModal(event)">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <!-- Modal Header -->
            <div class="sticky top-0 flex items-center justify-between border-b border-gray-200 px-6 py-4 bg-white">
                <h2 id="modalTitle" class="text-2xl font-bold text-gray-900"></h2>
                <button onclick="closeGalleryModal()" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <!-- Image -->
                <img id="modalImage" src="" alt="" class="w-full h-auto rounded-lg mb-6 object-contain">

                <!-- Details -->
                <div class="space-y-4">
                    <!-- Category -->
                    <div id="modalCategory" class="hidden">
                        <span id="categoryBadge" class="inline-block px-3 py-1 rounded-full text-xs font-semibold"></span>
                    </div>

                    <!-- Description -->
                    <div id="modalDescription" class="hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                        <p id="descriptionText" class="text-gray-600 leading-relaxed"></p>
                    </div>

                    <!-- Photographer -->
                    <div id="modalPhotographer" class="hidden">
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold">Photographer:</span>
                            <span id="photographerName"></span>
                        </p>
                    </div>

                    <!-- Date -->
                    <div id="modalDate" class="hidden">
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold">Photo Date:</span>
                            <span id="photoDateText"></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 flex justify-end">
                <button onclick="closeGalleryModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-colors duration-200 font-medium">
                    Close
                </button>
            </div>
        </div>
    </div>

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

        #galleryModal:not(.hidden) {
            animation: fadeIn 0.3s ease-out;
        }

        #galleryModal:not(.hidden) .bg-white {
            animation: slideUp 0.3s ease-out;
        }
    </style>

    <script>
        function openGalleryModal(gallery) {
            const modal = document.getElementById('galleryModal');

            // Set image and title
            document.getElementById('modalTitle').textContent = gallery.title;
            document.getElementById('modalImage').src = gallery.image_url;
            document.getElementById('modalImage').alt = gallery.title;

            // Set category
            if (gallery.category_label) {
                const categoryDiv = document.getElementById('modalCategory');
                const categoryBadge = document.getElementById('categoryBadge');
                categoryBadge.textContent = gallery.category_label;
                categoryBadge.style.backgroundColor = gallery.category_color + '20';
                categoryBadge.style.color = gallery.category_color;
                categoryDiv.classList.remove('hidden');
            } else {
                document.getElementById('modalCategory').classList.add('hidden');
            }

            // Set description
            if (gallery.description) {
                document.getElementById('descriptionText').textContent = gallery.description;
                document.getElementById('modalDescription').classList.remove('hidden');
            } else {
                document.getElementById('modalDescription').classList.add('hidden');
            }

            // Set photographer
            if (gallery.photographer) {
                document.getElementById('photographerName').textContent = gallery.photographer;
                document.getElementById('modalPhotographer').classList.remove('hidden');
            } else {
                document.getElementById('modalPhotographer').classList.add('hidden');
            }

            // Set date
            if (gallery.photo_date) {
                const date = new Date(gallery.photo_date);
                document.getElementById('photoDateText').textContent = date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                document.getElementById('modalDate').classList.remove('hidden');
            } else {
                document.getElementById('modalDate').classList.add('hidden');
            }

            // Show modal
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeGalleryModal(event) {
            if (event && event.target.id !== 'galleryModal') {
                return;
            }

            const modal = document.getElementById('galleryModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('galleryModal');
                if (!modal.classList.contains('hidden')) {
                    closeGalleryModal();
                }
            }
        });
    </script>

    <!-- Load More Button -->
    @if($hasMore)
        <div class="flex justify-center pt-6">
            <button
                wire:click="loadMore"
                wire:loading.attr="disabled"
                class="px-8 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <span wire:loading.remove wire:target="loadMore">Load More</span>
                <span wire:loading wire:target="loadMore">
                    <span class="inline-block animate-spin">⟳</span> Loading...
                </span>
            </button>
        </div>
    @else
        @if(count($galleries) > 0)
            <div class="flex justify-center pt-6">
                <p class="text-gray-500">All photos loaded</p>
            </div>
        @endif
    @endif
</div>
