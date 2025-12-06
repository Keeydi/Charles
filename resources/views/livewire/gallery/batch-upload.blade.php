<div class="space-y-6 sm:space-y-8">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 p-4">
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="upload" class="space-y-5 sm:space-y-6">
        <!-- Album Selection/Creation -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">Album</h3>

            <div class="space-y-4">
                <div class="flex items-center">
                    <input type="radio"
                        id="use_existing"
                        value="0"
                        wire:model.live="create_new_album"
                        class="w-4 h-4 text-blue-600 cursor-pointer">
                    <label for="use_existing" class="ml-3 text-gray-700 cursor-pointer">Use Existing Album</label>
                </div>

                @if (!$create_new_album)
                    <select wire:model="album_id"
                        class="w-full border-2 rounded-lg px-4 py-2 bg-white text-gray-900 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        <option value="">-- Select an album (optional) --</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->name }}</option>
                        @endforeach
                    </select>
                @endif

                <div class="flex items-center">
                    <input type="radio"
                        id="create_new"
                        value="1"
                        wire:model.live="create_new_album"
                        class="w-4 h-4 text-blue-600 cursor-pointer">
                    <label for="create_new" class="ml-3 text-gray-700 cursor-pointer">Create New Album</label>
                </div>

                @if ($create_new_album)
                    <div class="space-y-4 mt-4 p-4 bg-blue-50 rounded-lg">
                        <div>
                            <label for="album_name" class="block text-sm font-medium text-gray-700 mb-1">
                                Album Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                id="album_name"
                                wire:model="album_name"
                                placeholder="Enter album name"
                                class="w-full border-2 rounded-lg px-4 py-2 text-gray-900 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            @error('album_name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="album_description" class="block text-sm font-medium text-gray-700 mb-1">
                                Album Description
                            </label>
                            <textarea id="album_description"
                                wire:model="album_description"
                                rows="3"
                                placeholder="Enter album description (optional)"
                                class="w-full border-2 rounded-lg px-4 py-2 text-gray-900 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                            @error('album_description')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Category Selection -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Category</h3>

            <select wire:model="category"
                class="w-full border-2 rounded-lg px-4 py-2 bg-white text-gray-900 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                <option value="masses_liturgy">Masses & Liturgy</option>
                <option value="events_celebrations">Events & Celebrations</option>
                <option value="community_service">Community Service</option>
                <option value="church_facilities">Church Facilities</option>
                <option value="sacraments">Sacraments</option>
                <option value="youth_ministry">Youth Ministry</option>
            </select>
            @error('category')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- File Upload -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload Photos</h3>

            <!-- Upload Area -->
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-500 transition-colors cursor-pointer"
                x-data
                @dragover.prevent="$el.classList.add('border-blue-500', 'bg-blue-50')"
                @dragleave.prevent="$el.classList.remove('border-blue-500', 'bg-blue-50')"
                @drop.prevent="$el.classList.remove('border-blue-500', 'bg-blue-50'); $refs.fileInput.files = $event.dataTransfer.files; @this.updatedImages()">

                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33A3 3 0 0116.5 19.5H6.75z"></path>
                </svg>

                <label for="images" class="cursor-pointer">
                    <p class="text-lg font-semibold text-gray-900">Drag and drop your images here</p>
                    <p class="text-gray-500 text-sm mt-1">or</p>
                    <span class="text-blue-600 font-semibold">click to select files</span>
                    <p class="text-gray-500 text-xs mt-2">Supports: JPG, PNG, GIF, WebP (Max 5MB each)</p>
                </label>

                <input type="file"
                    id="images"
                    wire:model="images"
                    multiple
                    accept="image/*"
                    class="hidden"
                    x-ref="fileInput">
            </div>

            @error('images')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Preview Selected Files -->
        @if (!empty($previews))
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Selected Images ({{ count($previews) }})</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($previews as $index => $preview)
                        <div class="relative group border-2 border-gray-200 rounded-lg p-3 hover:border-blue-500 transition-colors">
                            <div class="aspect-square bg-gray-100 rounded mb-2 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>

                            <p class="text-sm font-medium text-gray-900 truncate">{{ $preview['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ $preview['size'] }}</p>

                            <button type="button"
                                wire:click="removeImage({{ $index }})"
                                class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white p-1 rounded opacity-0 group-hover:opacity-100 transition-opacity"
                                title="Remove image">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Upload Progress -->
        @if ($uploading && $uploadProgress > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-medium text-gray-900">Uploading...</p>
                    <p class="text-sm font-medium text-gray-600">{{ $uploadProgress }}%</p>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                        style="width: {{ $uploadProgress }}%"></div>
                </div>
            </div>
        @endif

        <!-- Submit Button -->
        <div class="flex gap-3">
            <button type="submit"
                :disabled="!@js(!empty($previews) && !$uploading)"
                wire:loading.attr="disabled"
                class="flex-1 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold py-3 rounded-lg transition-colors">
                <span wire:loading.remove>
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Upload {{ count($previews) }} Image{{ count($previews) !== 1 ? 's' : '' }}
                </span>
                <span wire:loading>
                    <svg class="w-5 h-5 inline mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Uploading...
                </span>
            </button>
        </div>

        @if ($errors->any() && $errors->has('upload'))
            <div class="rounded-lg bg-red-50 border border-red-200 p-4">
                <p class="text-sm font-medium text-red-800">{{ $errors->first('upload') }}</p>
            </div>
        @endif
    </form>
</div>
