<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\SacramentConfig;
use App\Models\ActivityLog;
use App\Notifications\BookingCreatedNotification;
use App\Support\SacramentFieldDefinitions;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class BookingController extends Controller
{
    /**
     * Show the booking form
     */
    public function show()
    {
        // Get all active sacrament configs with all their settings
        $sacramentConfigs = SacramentConfig::where('is_active', true)
            ->get()
            ->keyBy('sacrament_type');

        // Create a list of sacrament options for the dropdown
        $sacraments = $sacramentConfigs
            ->mapWithKeys(fn ($config) => [$config->sacrament_type => $config->sacrament_display_name])
            ->toArray();

        // Get field definitions for all sacraments
        $sacramentFieldDefinitions = SacramentFieldDefinitions::getDefinitions();

        return view('public.book-sacrament', [
            'sacraments' => $sacraments,
            'sacramentConfigs' => $sacramentConfigs,
            'sacramentFieldDefinitions' => $sacramentFieldDefinitions,
        ]);
    }

    /**
     * Get sacrament config via API (for jQuery/AJAX)
     */
    public function getConfig($sacramentType)
    {
        $config = SacramentConfig::where('sacrament_type', $sacramentType)->first();

        if (! $config) {
            return response()->json(['error' => 'Sacrament not found'], 404);
        }

        return response()->json([
            'sacrament_type' => $config->sacrament_type,
            'sacrament_display_name' => $config->sacrament_display_name,
            'allowed_days' => $config->allowed_days ?? [],
            'available_times' => $config->available_times ?? [],
            'pricing' => $config->pricing ?? [],
            'booking_policies' => $config->booking_policies ?? [],
        ]);
    }

    /**
     * Store a new booking
     */
    public function store(Request $request)
    {
        $sacramentType = $request->input('sacrament_type');

        // Get sacrament config
        $config = SacramentConfig::where('sacrament_type', $sacramentType)->first();

        // Validate basic fields
        $validated = $request->validate([
            'sacrament_type' => 'required|string',
            'number_of_people' => 'required|numeric|min:1|max:200',
            'requested_date' => 'required|date|after:today',
            'preferred_time' => 'required_unless:sacrament_type,wedding',
            'time_slot' => 'required_if:sacrament_type,wedding',
            'notes' => 'nullable|string',
        ]);

        // Sacrament-specific validation
        if ($sacramentType === 'binyag') {
            $validated = array_merge($validated, $request->validate([
                'child_name' => 'required|string',
                'birth_date' => 'required|date|before:today',
                'godparents' => 'required|string', // Can be JSON string or plain text
            ]));
        } elseif ($sacramentType === 'wedding') {
            $validated = array_merge($validated, $request->validate([
                'bride_name' => 'required|string',
                'groom_name' => 'required|string',
                'sponsors' => 'required|string', // Can be JSON string or plain text
                'bride_taga_langkaan' => 'boolean',
                'groom_taga_langkaan' => 'boolean',
            ]));
        }

        // Validate date restrictions
        $requestedDate = Carbon::parse($validated['requested_date']);
        $dayOfWeek = $requestedDate->dayOfWeek;

        if ($config && isset($config->booking_policies['allowed_days'])) {
            $allowedDays = collect($config->booking_policies['allowed_days'] ?? $config->allowed_days)
                ->map(fn ($d) => (int) $d)
                ->toArray();

            if (! in_array($dayOfWeek, $allowedDays)) {
                $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                $allowedDayNames = collect($allowedDays)
                    ->map(fn ($d) => $dayNames[$d])
                    ->join(', ', ' and ');

                return back()->withErrors([
                    'requested_date' => "This sacrament is only available on: {$allowedDayNames}",
                ])->withInput();
            }
        }

        // Additional validation rules per sacrament

        // Baptism (binyag): enforce fixed time slots per day
        if ($sacramentType === 'binyag') {
            $time = $validated['preferred_time'] ?? null;
            $isSaturday = $requestedDate->isSaturday();
            $isSunday = $requestedDate->isSunday();

            $isValidCombo = ($isSaturday && $time === '09:00')
                || ($isSunday && $time === '10:30');

            if (! $isValidCombo) {
                return back()->withErrors([
                    'preferred_time' => 'For baptism, only 9:00 AM is allowed on Saturdays and 10:30 AM on Sundays.',
                ])->withInput();
            }
        }

        // Validate wedding slot availability
        if ($sacramentType === 'wedding') {
            if (! Booking::isWeddingSlotAvailable($requestedDate, $validated['time_slot'])) {
                return back()->withErrors([
                    'time_slot' => 'The selected time slot is no longer available. Please choose another slot.',
                ])->withInput();
            }
        }

        // Validate blessing availability
        if ($sacramentType === 'pagpapahid_ng_langis') {
            if (! Booking::isPastorAvailableForBlessing($requestedDate)) {
                return back()->withErrors([
                    'requested_date' => 'The pastor is not available on this date. Please select another date.',
                ])->withInput();
            }
        }

        // Validate car blessing time slot
        if ($sacramentType === 'car_blessing') {
            if (! Booking::isTimeSlotAvailable($sacramentType, $requestedDate, $validated['preferred_time'])) {
                return back()->withErrors([
                    'requested_date' => 'The selected date and time is already booked. Please select another time.',
                ])->withInput();
            }
        }

        // Calculate amount
        $amount = $this->calculateAmount($sacramentType, $config, $requestedDate, $validated);

        // Prepare sacrament-specific data
        $sacramentSpecificData = [];
        if ($sacramentType === 'binyag') {
            $sacramentSpecificData = [
                'child_name' => $validated['child_name'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'godparents' => $validated['godparents'] ?? null,
                'fee_type' => $requestedDate->isSaturday() ? 'saturday' : 'sunday',
            ];
        } elseif ($sacramentType === 'wedding') {
            $sacramentSpecificData = [
                'bride_name' => $validated['bride_name'] ?? null,
                'groom_name' => $validated['groom_name'] ?? null,
                'bride_taga_langkaan' => $validated['bride_taga_langkaan'] ?? false,
                'groom_taga_langkaan' => $validated['groom_taga_langkaan'] ?? false,
            ];
        }

        // Process godparents/sponsors - handle JSON format
        $godparentsData = null;
        $sponsorsData = null;
        
        if ($sacramentType === 'binyag' && isset($validated['godparents'])) {
            // Try to parse as JSON, if it fails, treat as plain string
            $godparentsJson = json_decode($validated['godparents'], true);
            $godparentsData = is_array($godparentsJson) ? json_encode($godparentsJson) : $validated['godparents'];
        }
        
        if ($sacramentType === 'wedding' && isset($validated['sponsors'])) {
            // Try to parse as JSON, if it fails, treat as plain string
            $sponsorsJson = json_decode($validated['sponsors'], true);
            $sponsorsData = is_array($sponsorsJson) ? json_encode($sponsorsJson) : $validated['sponsors'];
        }

        // Create booking
        try {
            $booking = Booking::create([
                'parishioner_id' => Auth::guard('parishioner')->id(),
                'sacrament_type' => $sacramentType,
                'sacrament_config_id' => $config?->id,
                'requested_date' => $validated['requested_date'],
                'time_slot' => $sacramentType === 'wedding' ? $validated['time_slot'] : $validated['preferred_time'],
                'number_of_people' => $validated['number_of_people'],
                'notes' => $validated['notes'] ?? null,
                'amount' => $amount,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'sponsors' => $sponsorsData,
                'sacrament_specific_data' => json_encode($sacramentSpecificData),
            ]);
            
            // Update godparents in sacrament_specific_data if it's binyag
            if ($sacramentType === 'binyag' && $godparentsData) {
                $sacramentSpecificData['godparents'] = $godparentsData;
                $booking->update(['sacrament_specific_data' => json_encode($sacramentSpecificData)]);
            }

            // Audit log: booking created
            ActivityLog::record(
                action: 'booking.created',
                description: 'Booking created for ' . $sacramentType,
                subject: $booking,
                causer: Auth::guard('parishioner')->user(),
                properties: [
                    'sacrament_type' => $sacramentType,
                    'requested_date' => $validated['requested_date'],
                    'time_slot' => $booking->time_slot,
                    'amount' => $amount,
                    'status' => $booking->status,
                ]
            );

            // Email notifications – booking created (parishioner + admin) - send immediately
            try {
                $parishioner = Auth::guard('parishioner')->user();
                if ($parishioner && !empty($parishioner->email)) {
                    \Log::info('Sending booking creation email to parishioner', [
                        'booking_id' => $booking->id,
                        'parishioner_id' => $parishioner->id,
                        'parishioner_email' => $parishioner->email,
                        'parishioner_name' => $parishioner->full_name,
                    ]);
                    
                    // Send immediately without queue
                    $parishioner->notifyNow(new BookingCreatedNotification($booking));
                    
                    \Log::info('Booking creation email sent successfully to parishioner', [
                        'booking_id' => $booking->id,
                        'email' => $parishioner->email,
                    ]);
                } else {
                    \Log::warning('Cannot send booking creation email - parishioner or email missing', [
                        'booking_id' => $booking->id,
                        'has_parishioner' => $parishioner ? 'yes' : 'no',
                        'parishioner_email' => $parishioner?->email ?? 'N/A',
                    ]);
                }

                $adminEmail = config('mail.from.address');
                if ($adminEmail) {
                    \Log::info('Sending booking creation email to admin', [
                        'booking_id' => $booking->id,
                        'admin_email' => $adminEmail,
                    ]);
                    
                    // Send immediately without queue
                    Notification::route('mail', $adminEmail)
                        ->notifyNow(new BookingCreatedNotification($booking));
                    
                    \Log::info('Booking creation email sent successfully to admin', [
                        'booking_id' => $booking->id,
                        'email' => $adminEmail,
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send booking creation email', [
                    'booking_id' => $booking->id,
                    'parishioner_email' => $parishioner?->email ?? 'N/A',
                    'admin_email' => config('mail.from.address'),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            session()->flash('success', 'Your booking request has been submitted successfully! Please proceed to the church to finalize the payment and booking within 24 hours.');

            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            \Log::error('Booking submission failed', [
                'error' => $e->getMessage(),
                'sacrament_type' => $sacramentType,
                'parishioner_id' => Auth::guard('parishioner')->id(),
            ]);

            return back()->withErrors([
                'submit' => 'There was an error submitting your booking. Please try again.',
            ])->withInput();
        }
    }

 /**
     * Calculate the booking amount
     */
    private function calculateAmount($sacramentType, $config, $requestedDate, $validated)
    {
        \Log::info('BookingController calculateAmount called', [
            'sacrament_type' => $sacramentType,
            'has_config' => !is_null($config),
        ]);


        // Wedding has 3-tier pricing based on taga langkaan status (hardcoded)
        if ($sacramentType === 'wedding') {
            $bothTagaLangkaan = ($validated['bride_taga_langkaan'] ?? false) && ($validated['groom_taga_langkaan'] ?? false);
            $oneTagaLangkaan = ($validated['bride_taga_langkaan'] ?? false) || ($validated['groom_taga_langkaan'] ?? false);


            \Log::info('Wedding pricing calculation', [
                'bride_taga_langkaan' => $validated['bride_taga_langkaan'] ?? false,
                'groom_taga_langkaan' => $validated['groom_taga_langkaan'] ?? false,
                'both_taga_langkaan' => $bothTagaLangkaan,
                'one_taga_langkaan' => $oneTagaLangkaan,
            ]);


            if ($bothTagaLangkaan) {
                \Log::info('Returning both_taga_langkaan price', ['amount' => 3000]);
                return 3000; // Both taga langkaan
            } elseif ($oneTagaLangkaan) {
                \Log::info('Returning one_taga_langkaan price', ['amount' => 4000]);
                return 4000; // One taga langkaan
            } else {
                \Log::info('Returning both_not_taga_langkaan price', ['amount' => 5000]);
                return 5000; // Both not taga langkaan
            }
        }
       
        // Binyag has Saturday fee (hardcoded)
        if ($sacramentType === 'binyag') {
            if ($requestedDate->isSaturday()) {
                $saturdayFee = Booking::getSaturdayBaptismFee();
                \Log::info('Returning Saturday baptism price', ['amount' => $saturdayFee]);
                return $saturdayFee;
            }
            \Log::info('Binyag on Sunday - donation based (null)');
            return null; // Sunday baptism is donation-based
        }
       
        // Confirmation has fixed fee
        if ($sacramentType === 'confirmation') {
            \Log::info('Returning confirmation price', ['amount' => 200]);
            return 200;
        }
       
        // Other sacraments use config pricing if available
        if ($config && $config->pricing) {
            $pricing = $config->pricing;
            if (is_array($pricing) && isset($pricing['amount'])) {
                return $pricing['amount'];
            } elseif (is_numeric($pricing)) {
                return $pricing;
            }
        }


        \Log::info('No specific pricing found - returning null');
        return null;
    }
}
