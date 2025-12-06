<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Merchandise</h1>
            <p class="text-gray-600">Browse our collection of religious items and church merchandise</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Items</label>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" id="search"
                            placeholder="Search by name or description..."
                            class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition-colors duration-200">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            @if ($search)
                                <button type="button" wire:click="$set('search', '')"
                                    class="text-gray-400 hover:text-gray-600 focus:outline-none mr-2">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            @endif
                            <div class="pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sort -->
                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                    <div class="flex space-x-2">
                        <select wire:model.live="sortBy"
                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="name">Name</option>
                            <option value="price">Price</option>
                            <option value="stock">Stock</option>
                        </select>
                        <button wire:click="updateSorting('{{ $sortBy }}')"
                            class="px-3 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            @if ($sortDirection === 'asc')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path>
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path>
                                </svg>
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Grid -->
        @if ($items->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                @foreach ($items as $item)
                    <div
                        class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden">
                        <!-- Item Image -->
                        <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if ($item->images && is_string($item->images) && !empty($item->images))
                                <img src="{{ Storage::url($item->images) }}"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="text-center p-4">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <p class="text-xs text-gray-500">{{ $item->name }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Item Details -->
                        <div class="p-4">

                            <!-- Item Name -->
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $item->name }}</h3>

                            <!-- Description -->
                            @if ($item->description)
                                <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $item->description }}</p>
                            @endif

                            <!-- Price and Stock -->
                            <div class="flex items-center justify-between mb-3">
                                <span
                                    class="text-lg font-bold text-primary-600">₱{{ number_format($item->price, 2) }}</span>
                                <div class="text-right">
                                    @if ($item->stock > 0)
                                        <p class="text-sm text-green-600 font-medium">{{ $item->stock }} in stock</p>
                                    @else
                                        <p class="text-sm text-red-600 font-medium">Out of stock</p>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $items->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No items found</h3>
                <p class="text-gray-600 mb-6">Try adjusting your search or filters to find what you're looking for.</p>
                @if ($search)
                    <button wire:click="$set('search', '')"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-primary-600 bg-primary-100 hover:bg-primary-200 transition-colors">
                        Clear Search
                    </button>
                @endif
            </div>
        @endif

        <!-- Contact Information -->
        <div class="mt-12 bg-primary-50 rounded-lg p-6">
            <div class="text-center">
                <h3 class="text-lg font-semibold text-primary-900 mb-2">Interested in purchasing?</h3>
                <p class="text-primary-700 mb-4">Contact our parish office to arrange purchase and pickup</p>
                <div class="space-y-2 text-sm text-primary-800">
                    <p><strong>Phone:</strong> +63 07 662 0668</p>
                    <p><strong>Email:</strong> parokyanisanpablo16@yahoo.com</p>
                    <p><strong>Office Hours:</strong> Tue-Sat: 8:00 AM- 5:00PM/ Sunday: 8:00AM - 11:30AM</p>
                </div>
            </div>
        </div>

        <style>
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
    </div>
