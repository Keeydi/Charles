<?php

namespace App\Livewire\Gallery;

use App\Models\Album;
use App\Models\Gallery;
use Livewire\Component;
use Livewire\WithFileUploads;

class BatchUpload extends Component
{
    use WithFileUploads;

    public array $images = [];

    public string $album_name = '';

    public string $album_description = '';

    public string $category = 'events_celebrations';

    public bool $create_new_album = false;

    public ?int $album_id = null;

    public array $previews = [];

    public bool $uploading = false;

    public int $uploadProgress = 0;

    protected $rules = [
        'images.*' => 'image|max:5120',
        'album_name' => 'required_if:create_new_album,true|max:255',
        'album_description' => 'max:1000',
        'category' => 'required|string',
        'album_id' => 'nullable|integer|exists:albums,id',
    ];

    public function getAlbumsProperty(): \Illuminate\Database\Eloquent\Collection
    {
        return Album::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function updatedImages(): void
    {
        $this->validate(['images.*' => 'image|max:5120']);
        $this->generatePreviews();
    }

    public function generatePreviews(): void
    {
        $this->previews = [];
        foreach ($this->images as $index => $image) {
            $this->previews[$index] = [
                'name' => $image->getClientOriginalName(),
                'size' => round($image->getSize() / 1024, 2).' KB',
            ];
        }
    }

    public function removeImage(int $index): void
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images);
        $this->generatePreviews();
    }

    public function upload(): void
    {
        $this->validate();

        if (empty($this->images)) {
            $this->addError('images', 'Please select at least one image to upload.');

            return;
        }

        $this->uploading = true;

        try {
            // Create album if needed
            if ($this->create_new_album) {
                $album = Album::create([
                    'name' => $this->album_name,
                    'description' => $this->album_description,
                    'is_active' => true,
                ]);
                $this->album_id = $album->id;
            }

            $totalImages = count($this->images);
            foreach ($this->images as $index => $image) {
                $path = $image->store('gallery', 'public');

                Gallery::create([
                    'album_id' => $this->album_id,
                    'title' => pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME),
                    'image_path' => $path,
                    'category' => $this->category,
                    'is_active' => true,
                    'is_featured' => false,
                ]);

                $this->uploadProgress = round(((($index + 1) / $totalImages) * 100));
            }

            $this->dispatch('gallery-uploaded');
            $this->reset(['images', 'previews', 'album_name', 'album_description', 'album_id', 'create_new_album']);
            $this->uploadProgress = 0;

            session()->flash('success', count($this->images).' images uploaded successfully!');
        } catch (\Exception $e) {
            $this->addError('upload', 'Failed to upload images: '.$e->getMessage());
        } finally {
            $this->uploading = false;
        }
    }

    public function render()
    {
        return view('livewire.gallery.batch-upload', [
            'albums' => $this->albums,
        ]);
    }
}
