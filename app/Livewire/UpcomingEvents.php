<?php

namespace App\Livewire;

use App\Models\Event;
use Livewire\Component;

class UpcomingEvents extends Component
{
    public int $eventsToShow = 3;

    public function loadMore(): void
    {
        $this->eventsToShow += 3;
        \Log::info('Load More clicked - Events to show: '.$this->eventsToShow);
    }

    public function render()
    {
        // Get all featured events (no filtering - filtering happens client-side)
        $featuredEvents = Event::active()
            ->upcoming()
            ->where('is_featured', true)
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->get();

        // Get all regular events (no filtering - filtering happens client-side)
        $allRegularEvents = Event::active()
            ->upcoming()
            ->where('is_featured', false)
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->get();

        // Only show the limited number of events
        $regularEvents = $allRegularEvents->take($this->eventsToShow);
        $totalRegularEvents = $allRegularEvents->count();
        $hasMoreEvents = $totalRegularEvents > $this->eventsToShow;

        return view('livewire.upcoming-events', [
            'featuredEvents' => $featuredEvents,
            'regularEvents' => $regularEvents,
            'totalRegularEvents' => $totalRegularEvents,
            'hasMoreEvents' => $hasMoreEvents,
            'eventsToShow' => $this->eventsToShow,
        ]);
    }
}
