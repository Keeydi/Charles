<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ChurchInfo extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'church_info';

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'priest_name',
        'priest_bio',
        'carousel_images',
        'about_us',
        'contact_info',
    ];

    protected $casts = [
        'carousel_images' => 'array',
        'contact_info' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('carousel')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('priest_photo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(200)
            ->sharpen(10);

        $this->addMediaConversion('carousel_large')
            ->width(1200)
            ->height(600)
            ->optimize();
    }
}
