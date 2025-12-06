@php
    $record = $getRecord();
    $imageUrl = $record->image_url ?? null;
    $imagePath = $record->image_path ?? null;
    $title = $record->title ?? 'Gallery Image';
    
    // Check if we have a valid image (not temp paths)
    $hasValidImage = $imageUrl && $imagePath && 
                     !str_contains($imagePath, 'tmp') && 
                     !str_contains($imagePath, 'Temp') &&
                     !str_contains($imagePath, '\\') &&
                     str_starts_with($imagePath, 'gallery/');
@endphp

<div class="flex items-center justify-center" style="position: relative;">
    @if($hasValidImage)
        <img 
            src="{{ $imageUrl }}" 
            alt="{{ $title }}"
            class="rounded-full object-cover"
            style="width: 60px; height: 60px; min-width: 60px; min-height: 60px; display: block;"
            loading="lazy"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
        />
        <div class="items-center justify-center w-[60px] h-[60px] rounded-full bg-gray-200" style="display: none;">
            <span class="text-gray-400 text-xs">No Image</span>
        </div>
    @else
        <div class="flex items-center justify-center w-[60px] h-[60px] rounded-full bg-gray-200">
            <span class="text-gray-400 text-xs">No Image</span>
        </div>
    @endif
</div>
