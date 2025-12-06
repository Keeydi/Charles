<?php

namespace App\Http\Controllers;

use App\Helpers\SettingsHelper;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Inventory;
use App\Models\MassSchedule;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $churchInfo = SettingsHelper::getChurchInfo();
        $massSchedules = MassSchedule::active()->orderBy('day_of_week')->orderBy('time')->get();
        $groupedSchedules = $massSchedules->groupBy('day_of_week');

        return view('public.index', compact('churchInfo', 'groupedSchedules'));
    }

    public function home()
    {
        $churchInfo = SettingsHelper::getChurchInfo();
        $massSchedules = MassSchedule::active()->orderBy('day_of_week')->orderBy('time')->get();
        $groupedSchedules = $massSchedules->groupBy('day_of_week');

        return view('public.home', compact('churchInfo', 'groupedSchedules'));
    }

    public function massSchedule()
    {
        $churchInfo = SettingsHelper::getChurchInfo();
        $massSchedules = MassSchedule::active()->orderBy('day_of_week')->orderBy('time')->get();
        $groupedSchedules = $massSchedules->groupBy('day_of_week');

        return view('public.mass-schedule', compact('churchInfo', 'groupedSchedules'));
    }

    public function contact()
    {
        $churchInfo = SettingsHelper::getChurchInfo();

        return view('public.contact', compact('churchInfo'));
    }

    public function about()
    {
        $churchInfo = SettingsHelper::getChurchInfo();

        return view('public.about', compact('churchInfo'));
    }

    public function dashboard()
    {
        $churchInfo = SettingsHelper::getChurchInfo();
        $massSchedules = MassSchedule::active()->orderBy('day_of_week')->orderBy('time')->get();
        $groupedSchedules = $massSchedules->groupBy('day_of_week');
        $inventory = Inventory::active()->inStock()->take(6)->get();

        return view('public.dashboard', compact('churchInfo', 'groupedSchedules', 'inventory'));
    }

    public function events()
    {
        $upcomingEvents = Event::active()
            ->upcoming()
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->get();

        $pastEvents = Event::active()
            ->past()
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->take(8)
            ->get();

        $featuredEvent = $upcomingEvents->where('is_featured', true)->first();
        $regularEvents = $upcomingEvents->where('is_featured', false);

        return view('public.events', compact('upcomingEvents', 'pastEvents', 'featuredEvent', 'regularEvents'));
    }

    public function gallery()
    {
        $featuredPhotos = Gallery::active()
            ->featured()
            ->orderBySortOrder()
            ->get();

        // Format featured photos for carousel component
        $carouselPhotos = $featuredPhotos->map(function (Gallery $photo) {
            return [
                'image_url' => $photo->image_url,
                'title' => $photo->title,
                'description' => $photo->description,
                'photographer' => $photo->photographer,
            ];
        })->filter(fn ($photo) => $photo['image_url'] !== null)->values()->all();

        return view('public.gallery', compact('featuredPhotos', 'carouselPhotos'));
    }

    public function announcements(Request $request)
    {
        $perPage = 6;
        $page = $request->get('page', 1);
        $category = $request->get('category', 'all');

        // Get all active announcements with category filter
        $query = Announcement::active()
            ->notExpired()
            ->orderByPriority();

        if ($category !== 'all') {
            $query->byCategory($category);
        }

        $announcements = $query->paginate($perPage, ['*'], 'page', $page);

        // Get featured announcements for the hero section
        $featuredAnnouncements = Announcement::active()
            ->notExpired()
            ->featured()
            ->orderByPriority()
            ->take(3)
            ->get();

        // Get category counts for filter buttons
        $categories = [
            'all' => 'All',
            'urgent' => 'Urgent',
            'mass_schedule' => 'Mass Schedule',
            'events' => 'Events',
            'general' => 'General',
            'ministry' => 'Ministry',
            'sacraments' => 'Sacraments',
        ];

        $categoryCounts = [];
        foreach ($categories as $key => $label) {
            if ($key === 'all') {
                $categoryCounts[$key] = Announcement::active()->notExpired()->count();
            } else {
                $categoryCounts[$key] = Announcement::active()->notExpired()->byCategory($key)->count();
            }
        }

        // If this is an AJAX request for load more
        if ($request->ajax()) {
            return response()->json([
                'announcements' => $announcements->items(),
                'hasMore' => $announcements->hasMorePages(),
                'nextPage' => $announcements->currentPage() + 1,
                'html' => view('public.partials.announcement-cards', ['announcements' => $announcements->items()])->render(),
            ]);
        }

        return view('public.announcements', compact(
            'announcements',
            'featuredAnnouncements',
            'categories',
            'categoryCounts',
            'category'
        ));
    }

    public function serveGalleryImage($filename)
    {
        $path = storage_path('app/public/gallery/'.$filename);

        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }
}
