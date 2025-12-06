@if($config)
<div class="space-y-4">
    <!-- Allowed Days -->
    @if(isset($config->booking_policies['allowed_days']) && count($config->booking_policies['allowed_days']) > 0)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div class="flex-1">
                    <h4 class="font-semibold text-blue-900 text-sm mb-2">Allowed Days</h4>
                    @php
                        $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                        $allowedDaysText = collect($config->booking_policies['allowed_days'])
                            ->map(fn($day) => $dayNames[(int)$day])
                            ->join(', ', ' and ');
                    @endphp
                    <p class="text-sm text-blue-800">{{ $allowedDaysText }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Available Times -->
    @if(isset($config->available_times) && count($config->available_times) > 0)
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <h4 class="font-semibold text-green-900 text-sm mb-2">Available Time Slots</h4>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($config->available_times as $slot)
                            @if(!isset($slot['is_available']) || $slot['is_available'])
                                <div class="flex items-center text-xs text-green-800">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2 flex-shrink-0"></span>
                                    @if(isset($slot['label']) && !empty($slot['label']))
                                        <span>{{ $slot['label'] }} ({{ \Carbon\Carbon::parse($slot['time'])->format('g:i A') }})</span>
                                    @else
                                        <span>{{ \Carbon\Carbon::parse($slot['time'])->format('g:i A') }}</span>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Booking Policies -->
    @if(isset($config->booking_policies) && is_array($config->booking_policies))
        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <h4 class="font-semibold text-amber-900 text-sm mb-2">Booking Policies</h4>
                    <div class="space-y-1 text-sm text-amber-800">
                        @if(isset($config->booking_policies['advance_booking_days']))
                            <div>
                                <span class="font-medium">Cancellation Notice:</span>
                                <span>{{ $config->booking_policies['advance_booking_days'] }} days advance notice required</span>
                            </div>
                        @endif
                        @if(isset($config->booking_policies['max_future_booking_months']))
                            <div>
                                <span class="font-medium">Booking Window:</span>
                                <span>Up to {{ $config->booking_policies['max_future_booking_months'] }} months in advance</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Pricing Information -->
    @if(isset($config->pricing) && is_array($config->pricing) && count($config->pricing) > 0)
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
                <div class="flex-1">
                    <h4 class="font-semibold text-purple-900 text-sm mb-2">Fee Information</h4>
                    <div class="space-y-1 text-sm text-purple-800">
                        @php
                            $pricing = $config->pricing;
                            if ($config->sacrament_type === 'wedding') {
                                if (isset($pricing['both_taga_langkaan'])) {
                                    echo '<div><span class="font-medium">Both Taga Langkaan:</span> ₱' . number_format($pricing['both_taga_langkaan'], 2) . '</div>';
                                }
                                if (isset($pricing['one_taga_langkaan'])) {
                                    echo '<div><span class="font-medium">One Taga Langkaan:</span> ₱' . number_format($pricing['one_taga_langkaan'], 2) . '</div>';
                                }
                                if (isset($pricing['both_not_taga_langkaan'])) {
                                    echo '<div><span class="font-medium">Both Not Taga Langkaan:</span> ₱' . number_format($pricing['both_not_taga_langkaan'], 2) . '</div>';
                                }
                            } elseif (isset($pricing['amount'])) {
                                echo '<div><span class="font-medium">Fee:</span> ₱' . number_format($pricing['amount'], 2) . '</div>';
                            } else {
                                echo '<div class="text-purple-700"><span class="font-medium italic">Donation-based</span></div>';
                            }
                        @endphp
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endif
