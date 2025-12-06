<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\SacramentConfig;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class BookingForm extends Component
{
    use WithFileUploads;

    public $sacrament_config_id = '';

    public $number_of_people = 1;

    public $requested_date = '';

    public $preferred_time = '';

    public $time_slot = ''; // For wedding time slots

    public $notes = '';

    public $child_name = '';

    public $birth_date = '';

    public $godparents = '';

    public $godparents_list = [];

    public $bride_name = '';

    public $groom_name = '';

    public $bride_taga_langkaan = false;

    public $groom_taga_langkaan = false;

    public $sponsors = '';

    public $special_requests = '';

    public $requirements = [];

    public $sponsor_list = [];

    public $calculated_amount = null;

    public $sacrament_config = null;

    public $available_wedding_slots = [];

    public $pastor_available = true;

    public $sacrament_options = [];

    public array $booked_dates = [];

    protected $rules = [
        'sacrament_config_id' => 'required|exists:sacrament_configs,id',
        'number_of_people' => 'required|numeric|min:1|max:200',
        'requested_date' => 'required|date|after:today',
        'child_name' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
        'birth_date' => 'nullable|date|before:today',
        'godparents' => 'nullable|string|max:500',
        'godparents_list.*.name' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
        'bride_name' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
        'groom_name' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
        'sponsors' => 'nullable|string|max:255',
        'time_slot' => 'nullable|string|max:255',
        'preferred_time' => 'nullable|string|max:255',
        'sponsor_list.*.name' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
    ];

    protected $messages = [
        'child_name.regex' => 'Child\'s full name can only contain letters and spaces.',
        'bride_name.regex' => 'Bride\'s full name can only contain letters and spaces.',
        'groom_name.regex' => 'Groom\'s full name can only contain letters and spaces.',
        'sponsor_list.*.name.regex' => 'Sponsor name can only contain letters and spaces.',
        'godparents_list.*.name.regex' => 'Godparent name can only contain letters and spaces.',
    ];

    public function mount(): void
    {
        $this->sponsor_list = [
            ['name' => '', 'relationship' => '', 'contact' => ''],
        ];
        
        $this->godparents_list = [
            ['name' => '', 'relationship' => '', 'contact' => ''],
        ];

        // Get sacrament options as ID => display_name pairs
        $this->sacrament_options = SacramentConfig::active()
            ->get()
            ->mapWithKeys(fn ($config) => [$config->id => $config->sacrament_display_name])
            ->toArray();
    }

    public function addSponsor()
    {
        $this->sponsor_list[] = ['name' => '', 'relationship' => '', 'contact' => ''];
    }

    public function removeSponsor($index)
    {
        if (count($this->sponsor_list) > 1) {
            unset($this->sponsor_list[$index]);
            $this->sponsor_list = array_values($this->sponsor_list);
        }
    }

    public function addGodparent()
    {
        $this->godparents_list[] = ['name' => '', 'relationship' => '', 'contact' => ''];
    }

    public function removeGodparent($index)
    {
        if (count($this->godparents_list) > 1) {
            unset($this->godparents_list[$index]);
            $this->godparents_list = array_values($this->godparents_list);
        }
    }

    public function updatedSacramentConfigId()
    {
        // Reset dependent fields
        $this->requested_date = '';
        $this->preferred_time = '';
        $this->resetErrorBag(['requested_date', 'preferred_time']);

        if ($this->sacrament_config_id) {
            $config = SacramentConfig::find($this->sacrament_config_id);
            if ($config) {
                $this->sacrament_config = [
                    'booking_policies' => $this->ensureArray($config->booking_policies),
                    'available_times' => $this->ensureArray($config->available_times),
                    'allowed_days' => $this->ensureArray($config->allowed_days),
                    'sacrament_type' => $config->sacrament_type,
                ];

                \Log::info('Sacrament config loaded', [
                    'sacrament_type' => $config->sacrament_type,
                    'available_times_raw' => $config->available_times,
                    'available_times_count' => count($this->sacrament_config['available_times']),
                    'available_times_array' => $this->sacrament_config['available_times'],
                    'sacrament_config' => $this->sacrament_config,
                ]);

                // Load booked dates for house_blessing and funeral only (prevent double booking for these sacraments)
                if (in_array($config->sacrament_type, ['house_blessing', 'funeral'])) {
                    $this->booked_dates = Booking::where('sacrament_config_id', $this->sacrament_config_id)
                        ->whereNotIn('status', ['cancelled', 'rejected'])
                        ->pluck('requested_date')
                        ->map(fn ($date) => $date->format('Y-m-d'))
                        ->toArray();
                } else {
                    $this->booked_dates = [];
                }
            } else {
                $this->sacrament_config = null;
                \Log::warning('Sacrament config not found', ['id' => $this->sacrament_config_id]);
                $this->booked_dates = [];
            }
            $this->calculateAmount();
        } else {
            $this->sacrament_config = null;
            $this->booked_dates = [];
        }

        $this->dispatch('sacrament-type-updated', $this->sacrament_config['sacrament_type'] ?? null);
    }

    /**
     * Ensure data is properly converted to array format
     */
    private function ensureArray($data)
    {
        // Already an array
        if (is_array($data)) {
            return $data;
        }

        // JSON string
        if (is_string($data)) {
            $decoded = json_decode($data, true);

            return is_array($decoded) ? $decoded : [];
        }

        // Object (from DB cast)
        if (is_object($data)) {
            return (array) $data;
        }

        // Null or other types
        return [];
    }

    public function updatedRequestedDate()
    {
        $this->calculateAmount();
        $this->validateDateRestrictions();
        $this->checkAvailability();
    }

    public function checkAvailability()
    {
        if (! $this->requested_date || ! $this->sacrament_config) {
            return;
        }

        $date = Carbon::parse($this->requested_date);
        $sacrament_type = $this->sacrament_config['sacrament_type'] ?? null;

        if (! $sacrament_type) {
            return;
        }

        // Check double-booking for house_blessing and funeral only
        if (in_array($sacrament_type, ['house_blessing', 'funeral'])) {
            $isDateBooked = Booking::where('sacrament_config_id', $this->sacrament_config_id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereDate('requested_date', $date->format('Y-m-d'))
                ->exists();

            if ($isDateBooked) {
                $this->addError('requested_date', 'The selected date is already booked for this sacrament. Please select another date.');
            }
        }

        // Check pastor availability for blessings
        if ($sacrament_type === 'pagpapahid_ng_langis') {
            $this->pastor_available = Booking::isPastorAvailableForBlessing($date);

            if (! $this->pastor_available) {
                $this->addError('requested_date', 'The pastor is not available on this date. Please select another date.');
            }
        }

        // Check time slot availability for sacraments with exclusive time slots (e.g., Car Blessing)
        if ($sacrament_type === 'car_blessing') {
            $timeSlotAvailable = Booking::isTimeSlotAvailable(
                $sacrament_type,
                $date,
                $this->preferred_time
            );

            if (! $timeSlotAvailable) {
                $this->addError('requested_date', 'The selected date and time is already booked. Please select another date or time.');
            }
        }
    }

    public function validateDateRestrictions()
    {
        $requested_date = $this->requested_date;
        $sacrament_type = $this->sacrament_type;

        if (! $requested_date || ! $sacrament_type) {
            return;
        }

        if (! $this->sacrament_config || ! isset($this->sacrament_config['allowed_days'])) {
            return;
        }

        // Clear any existing date errors first
        $this->resetErrorBag('requested_date');

        $selectedDate = new \DateTime($requested_date);
        $dayOfWeek = $selectedDate->format('w'); // 0 = Sunday, 1 = Monday, etc.

        // Convert allowed days to strings for comparison
        $allowedDays = collect($this->sacrament_config['allowed_days'])
            ->map(fn ($day) => (string) $day)
            ->toArray();

        if (! in_array((string) $dayOfWeek, $allowedDays)) {
            $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            $allowedDayNames = collect($this->sacrament_config['allowed_days'])
                ->map(fn ($day) => $dayNames[(int) $day])
                ->join(', ', ' and ');

            $this->addError('requested_date', "The selected sacrament is only available on: {$allowedDayNames}");

            return;
        }

        // Note: advance_booking_days is for cancellation/rescheduling policy, not initial booking requirements

        // Validate maximum future booking
        if (isset($this->sacrament_config['booking_policies']['max_future_booking_months'])) {
            $maxMonths = $this->sacrament_config['booking_policies']['max_future_booking_months'];
            $requestedDate = Carbon::parse($requested_date);
            $maxDate = Carbon::now()->addMonths($maxMonths);

            if ($requestedDate->isAfter($maxDate)) {
                $this->addError('requested_date', "Bookings can only be made up to {$maxMonths} months in advance.");

                return;
            }
        }
    }

    public function isWeekend()
    {
        if (! $this->requested_date) {
            return false;
        }

        $date = Carbon::parse($this->requested_date);
        $dayOfWeek = $date->dayOfWeek;

        // 0 = Sunday, 6 = Saturday
        return in_array($dayOfWeek, [0, 2, 3, 4, 5, 6]);
    }

    public function calculateAmount(): void
    {
        if (! $this->sacrament_config_id) {
            $this->calculated_amount = null;

            return;
        }

        // Get the sacrament config
        $config = SacramentConfig::find($this->sacrament_config_id);
        if (! $config) {
            $this->calculated_amount = null;

            return;
        }

        $sacrament_type = $config->sacrament_type;

        if ($config && isset($config->pricing)) {
            $pricing = $config->pricing;

            // Handle wedding pricing based on taga_langkaan status
            if ($sacrament_type === 'wedding') {
                $both_taga_langkaan = $this->bride_taga_langkaan && $this->groom_taga_langkaan;
                $one_taga_langkaan = $this->bride_taga_langkaan || $this->groom_taga_langkaan;

                if ($both_taga_langkaan && isset($pricing['both_taga_langkaan'])) {
                    $this->calculated_amount = $pricing['both_taga_langkaan'];
                } elseif ($one_taga_langkaan && isset($pricing['one_taga_langkaan'])) {
                    $this->calculated_amount = $pricing['one_taga_langkaan'];
                } elseif (isset($pricing['both_not_taga_langkaan'])) {
                    $this->calculated_amount = $pricing['both_not_taga_langkaan'];
                } elseif (isset($pricing['standard'])) {
                    $this->calculated_amount = $pricing['standard'];
                } else {
                    $this->calculated_amount = null;
                }
            } elseif ($sacrament_type === 'binyag' && $this->requested_date) {
                // Check if it's Saturday for binyag
                $date = Carbon::parse($this->requested_date);
                if ($date->isSaturday() && isset($pricing['saturday'])) {
                    $this->calculated_amount = $pricing['saturday'];
                } elseif (isset($pricing['standard'])) {
                    $this->calculated_amount = $pricing['standard'];
                } else {
                    $this->calculated_amount = null;
                }
            } elseif (isset($pricing['standard'])) {
                $this->calculated_amount = $pricing['standard'];
            } else {
                $this->calculated_amount = null;
            }
        } else {
            // Fallback to legacy hardcoded pricing for backward compatibility
            switch ($sacrament_type) {
                case 'wedding':
                    $both_taga_langkaan = $this->bride_taga_langkaan && $this->groom_taga_langkaan;
                    $one_taga_langkaan = $this->bride_taga_langkaan || $this->groom_taga_langkaan;

                    if ($both_taga_langkaan) {
                        $this->calculated_amount = 3000;
                    } elseif ($one_taga_langkaan) {
                        $this->calculated_amount = 4000;
                    } else {
                        $this->calculated_amount = 5000;
                    }
                    break;

                case 'confirmation':
                    $this->calculated_amount = 200;
                    break;

                case 'binyag':
                    if ($this->requested_date) {
                        $date = Carbon::parse($this->requested_date);
                        if ($date->isSaturday()) {
                            $this->calculated_amount = Booking::getSaturdayBaptismFee();
                        } else {
                            $this->calculated_amount = null;
                        }
                    } else {
                        $this->calculated_amount = null;
                    }
                    break;

                case 'first_communion':
                    $this->calculated_amount = null;
                    break;

                case 'confession':
                case 'pagpapahid_ng_langis':
                    $this->calculated_amount = 0;
                    break;

                default:
                    $this->calculated_amount = null;
                    break;
            }
        }
    }

    public function submit()
    {
        $sacrament_type = $this->sacrament_config['sacrament_type'] ?? null;

        \Log::info('Starting booking submission', [
            'sacrament_type' => $sacrament_type,
            'sacrament_config_id' => $this->sacrament_config_id,
            'user_id' => Auth::guard('parishioner')->id(),
        ]);

        try {
            $validatedData = $this->validate();
            \Log::info('Validation passed', $validatedData);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Booking validation failed', [
                'errors' => $e->errors(),
                'sacrament_type' => $sacrament_type,
                'time_slot' => $this->time_slot,
                'preferred_time' => $this->preferred_time,
            ]);
            throw $e;
        }

        $formData = [
            'sacrament_config_id' => $this->sacrament_config_id,
            'sacrament_type' => $sacrament_type,
            'number_of_people' => $this->number_of_people,
            'requested_date' => $this->requested_date,
            'preferred_time' => $this->preferred_time,
            'time_slot' => $this->time_slot,
            'notes' => $this->notes,
            'child_name' => $this->child_name,
            'birth_date' => $this->birth_date,
            'godparents' => $this->godparents,
            'bride_name' => $this->bride_name,
            'groom_name' => $this->groom_name,
            'sponsors' => $this->sponsors,
            'special_requests' => $this->special_requests,
        ];

        // Check if user is authenticated
        if (! Auth::guard('parishioner')->check()) {
            session()->flash('error', 'You must be logged in to book a sacrament.');

            return redirect()->route('parishioner.login');
        }

        // Note: advance_booking_days in config is for cancellation/rescheduling policy, not booking validation
        // Basic validation: cannot book for past dates (already handled by form min date)
        $requestedDate = Carbon::parse($formData['requested_date']);
        if ($requestedDate->isPast()) {
            session()->flash('error', 'Cannot book for past dates.');

            return;
        }

        // Additional validation for blessings
        if ($sacrament_type === 'pagpapahid_ng_langis') {
            if (! Booking::isPastorAvailableForBlessing($requestedDate)) {
                session()->flash('error', 'The pastor is not available on the selected date. Please choose another date.');

                return;
            }
        }

        // Additional validation: prevent double booking for house_blessing and funeral only
        if (in_array($sacrament_type, ['house_blessing', 'funeral'])) {
            $isDateBooked = Booking::where('sacrament_config_id', $this->sacrament_config_id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereDate('requested_date', $requestedDate->format('Y-m-d'))
                ->exists();

            if ($isDateBooked) {
                $this->addError('requested_date', 'The selected date is already booked for this sacrament. Please select another date.');
                session()->flash('error', 'The selected date is already booked for this sacrament. Please select another date.');

                return;
            }
        }

        // Additional validation for car blessing and other exclusive time slot sacraments
        if ($sacrament_type === 'car_blessing') {
            if (! Booking::isTimeSlotAvailable($sacrament_type, $requestedDate, $this->preferred_time)) {
                session()->flash('error', 'The selected date and time is no longer available. Please select another time.');

                return;
            }
        }

        // Additional validation for baptism schedule restrictions
        if ($sacrament_type === 'binyag') {
            $dayOfWeek = $requestedDate->dayOfWeek; // 0 = Sunday, 6 = Saturday
            $timeSlot = \Carbon\Carbon::parse($this->preferred_time, 'g:i A')->format('H:i');

            if ($dayOfWeek == 6 && $timeSlot !== '09:00') { // Saturday
                $this->addError('preferred_time', 'Baptism on Saturday is only available at 9:00 AM.');
                session()->flash('error', 'Baptism on Saturday is only available at 9:00 AM.');

                return;
            } elseif ($dayOfWeek == 0 && $timeSlot !== '10:30') { // Sunday
                $this->addError('preferred_time', 'Baptism on Sunday is only available at 10:30 AM.');
                session()->flash('error', 'Baptism on Sunday is only available at 10:30 AM.');

                return;
            }
        }

        try {
            // Handle file uploads
            $uploadedFiles = [];
            if (isset($formData['requirements']) && $formData['requirements']) {
                foreach ($formData['requirements'] as $file) {
                    $uploadedFiles[] = $file->store('booking-documents', 'private');
                }
            }

            // Prepare sacrament-specific data
            $sacramentSpecificData = [];
            if ($formData['sacrament_type'] === 'binyag') {
                $sacramentSpecificData = [
                    'child_name' => $formData['child_name'] ?? null,
                    'birth_date' => $formData['birth_date'] ?? null,
                    'godparents' => !empty($this->godparents_list) ? json_encode(array_filter($this->godparents_list, fn ($godparent) => !empty($godparent['name']))) : ($formData['godparents'] ?? null),
                ];
            } elseif ($formData['sacrament_type'] === 'wedding') {
                $sacramentSpecificData = [
                    'bride_name' => $formData['bride_name'] ?? null,
                    'groom_name' => $formData['groom_name'] ?? null,
                ];
            }

            \Log::info('Attempting to create booking', [
                'formData' => $formData,
                'sacramentSpecificData' => $sacramentSpecificData,
            ]);

            // Create booking
            $bookingData = [
                'parishioner_id' => Auth::guard('parishioner')->id(),
                'sacrament_type' => $sacrament_type,
                'sacrament_config_id' => $formData['sacrament_config_id'],
                'requested_date' => $formData['requested_date'],
                'time_slot' => $formData['preferred_time'],
                'number_of_people' => $formData['number_of_people'],
                'notes' => $formData['notes'] ?? null,
                'sponsors' => ! empty($this->sponsor_list) ? json_encode(array_filter($this->sponsor_list, fn ($sponsor) => ! empty($sponsor['name']))) : '[]',
                'requirements_uploaded' => $uploadedFiles,
                'amount' => $this->calculated_amount,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'created_by' => Auth::guard('parishioner')->id(),
                'sacrament_specific_data' => json_encode($sacramentSpecificData),
            ];

            \Log::info('Booking data prepared', $bookingData);

            $booking = Booking::create($bookingData);

            session()->flash('success', 'Your booking request has been submitted successfully! please proceed to the church to finalize the payment and booking within 24 hours.');

            // Reset form
            $this->reset([
                'sacrament_config_id', 'requested_date', 'preferred_time', 'notes',
                'child_name', 'birth_date', 'godparents', 'bride_name', 'groom_name',
                'bride_taga_langkaan', 'groom_taga_langkaan', 'sponsors', 'special_requests', 'requirements',
            ]);
            $this->number_of_people = 1;
            $this->calculated_amount = null;
            $this->sacrament_config = null;
            $this->sponsor_list = [['name' => '', 'relationship' => '', 'contact' => '']];
            $this->godparents_list = [['name' => '', 'relationship' => '', 'contact' => '']];

            // Redirect to dashboard or bookings page
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            \Log::error('Booking submission failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'sacrament_config_id' => $this->sacrament_config_id,
                'parishioner_id' => Auth::guard('parishioner')->id(),
            ]);
            session()->flash('error', 'There was an error submitting your booking: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.booking-form')->layout('components.layouts.app', ['title' => 'Book Sacrament']);
    }
}
