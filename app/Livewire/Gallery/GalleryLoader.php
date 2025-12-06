<?php

namespace App\Livewire\Gallery;

use App\Models\Gallery;
use Livewire\Attributes\Url;
use Livewire\Component;

class GalleryLoader extends Component
{
    #[Url]
    public ?string $category = null;

    public int $perPage = 8;

    public int $currentPage = 1;

    public array $galleries = [];

    public bool $hasMore = true;

    public function mount(): void
    {
        $this->loadMore();
    }

    public function loadMore(): void
    {
        $query = Gallery::active()->orderBySortOrder();

        if ($this->category && $this->category !== 'all') {
            $query->byCategory($this->category);
        }

        // Get total count to determine if more exists
        $total = $query->count();
        $loaded = count($this->galleries);

        // Fetch items for current page
        $items = $query->offset($loaded)
            ->limit($this->perPage)
            ->get()
            ->map(function ($gallery) {
                return array_merge(
                    $gallery->toArray(),
                    [
                        'image_url' => $gallery->image_url,
                        'category_label' => $gallery->category_label,
                        'category_color' => $gallery->category_color,
                    ]
                );
            })
            ->toArray();

        // Append to existing galleries
        $this->galleries = array_merge($this->galleries, $items);

        // Check if more pages exist
        $this->hasMore = ($loaded + count($items)) < $total;

        $this->currentPage++;
    }

    public function updateCategory(?string $category = null): void
    {
        $this->category = $category;
        $this->galleries = [];
        $this->currentPage = 1;
        $this->hasMore = true;
        $this->loadMore();
    }

    public function render()
    {
        return view('livewire.gallery.gallery-loader');
    }
}
