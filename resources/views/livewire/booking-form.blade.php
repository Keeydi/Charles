<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-6 sm:py-8 lg:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow-2xl rounded-2xl sm:rounded-3xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 text-white">
                <h1 class="text-2xl sm:text-3xl font-bold text-center">Book a Sacrament</h1>
                <p class="text-center text-primary-100 mt-2 text-sm sm:text-base">Complete all required information</p>
            </div>

            <!-- Form Content -->
            <div class="px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <!-- Flash Messages -->
                @if (session()->has('error'))
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-semibold">Booking Error</p>
                                <p class="text-sm mt-1">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-semibold">Success</p>
                                <p class="text-sm mt-1">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form wire:submit="submit" class="space-y-8">
                    <!-- Sacrament Information Section -->
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6">Sacrament Information</h3>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Sacrament Type -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Sacrament Type <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="sacrament_config_id"
                                        class="w-full appearance-none bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                    <option value="">Select a sacrament</option>
                                    @forelse($sacrament_options as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @empty
                                        <option value="" disabled>No sacraments available</option>
                                    @endforelse
                                </select>
                                @error('sacrament_config_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Number of People -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Number of People <span class="text-red-500">*</span>
                                </label>
                                <input type="number" wire:model="number_of_people" min="1" max="200"
                                       class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                @error('number_of_people')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Requested Date with Calendar -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Requested Date <span class="text-red-500">*</span>
                                </label>

                                @if(!$sacrament_config_id)
                                    <div class="bg-gray-100 border-2 border-gray-200 rounded-xl p-6">
                                        <p class="text-sm text-gray-500 text-center">Please select a sacrament type first</p>
                                    </div>
                                @else
                                    <!-- Calendar Container -->
                                    <div id="bookingCalendar"
                                         class="bg-white border-2 border-gray-200 rounded-xl p-4 mb-4"
                                         data-allowed-days='@json($sacrament_config['allowed_days'] ?? [])'
                                         data-booked-dates='@json($booked_dates)'
                                         data-min-date="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                         data-max-date="@if($sacrament_config && isset($sacrament_config['booking_policies']['max_future_booking_months'])){{ date('Y-m-d', strtotime('+' . $sacrament_config['booking_policies']['max_future_booking_months'] . ' months')) }}@else{{ date('Y-m-d', strtotime('+12 months')) }}@endif"
                                         style="font-size: 0.875rem;">
                                    </div>

                                    <!-- Selected Date Display -->
                                    <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-4">
                                        <p class="text-sm text-blue-700">
                                            <span class="font-semibold">Selected Date:</span>
                                            <span id="selectedDateDisplay" class="ml-2">
                                                @if($requested_date)
                                                    {{ \Carbon\Carbon::parse($requested_date)->format('l, F j, Y') }}
                                                @else
                                                    <span class="text-blue-500">No date selected</span>
                                                @endif
                                            </span>
                                        </p>
                                    </div>

                                    <!-- Hidden input for form submission -->
                                    <input type="hidden"
                                           id="requestedDateInput"
                                           wire:model="requested_date"
                                           value="{{ $requested_date }}">

                                    @error('requested_date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror

                                    <!-- Available Days Info -->
                                    @if($sacrament_config && isset($sacrament_config['allowed_days']))
                                        <div class="mt-4 text-sm text-blue-600 bg-blue-50 border border-blue-200 rounded-lg p-3">
                                            @php
                                                $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                                $allowedDays = collect($sacrament_config['allowed_days'])
                                                    ->map(fn($day) => $dayNames[(int)$day])
                                                    ->join(', ', ' and ');
                                            @endphp
                                            <div class="flex items-center mb-2">
                                                <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <span class="font-semibold">Available Days:</span>
                                            </div>
                                            <p>{{ $allowedDays }}</p>
                                            <p class="text-xs text-blue-500 mt-2">Grayed out dates are unavailable</p>
                                            @if(isset($sacrament_config['booking_policies']['advance_booking_days']))
                                                <p class="text-xs mt-2 text-blue-700">
                                                    Cancellation requires {{ $sacrament_config['booking_policies']['advance_booking_days'] }} days notice
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Booked Dates Info (for house_blessing and funeral only) -->
                                    @if($sacrament_config && in_array($sacrament_config['sacrament_type'], ['house_blessing', 'funeral']) && count($booked_dates) > 0)
                                        <div class="mt-4 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                                            <div class="flex items-center mb-2">
                                                <svg class="w-4 h-4 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2m0-14a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span class="font-semibold">Booked Dates:</span>
                                            </div>
                                            <p class="text-xs text-red-700">The highlighted red dates are already booked for this sacrament. Please select an available date.</p>
                                        </div>
                                    @endif

                                    <!-- jQuery + Simple Calendar -->
                                    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
                                    <style>
                                        .calendar-container {
                                            background: white;
                                            border: 2px solid #e5e7eb;
                                            border-radius: 0.75rem;
                                            padding: 1rem;
                                            margin-bottom: 1rem;
                                        }

                                        .calendar-header {
                                            display: flex;
                                            justify-content: space-between;
                                            align-items: center;
                                            margin-bottom: 1rem;
                                            font-weight: 600;
                                            color: #374151;
                                        }

                                        .calendar-header button {
                                            background-color: rgb(79, 70, 229);
                                            color: white;
                                            border: none;
                                            padding: 0.5rem 1rem;
                                            border-radius: 0.375rem;
                                            cursor: pointer;
                                            font-size: 0.875rem;
                                        }

                                        .calendar-header button:hover {
                                            background-color: rgb(67, 56, 202);
                                        }

                                        .calendar-weekdays {
                                            display: grid;
                                            grid-template-columns: repeat(7, 1fr);
                                            gap: 0.5rem;
                                            margin-bottom: 0.5rem;
                                        }

                                        .calendar-weekday {
                                            text-align: center;
                                            font-weight: 600;
                                            font-size: 0.75rem;
                                            color: #6b7280;
                                            padding: 0.5rem;
                                        }

                                        .calendar-days {
                                            display: grid;
                                            grid-template-columns: repeat(7, 1fr);
                                            gap: 0.5rem;
                                        }

                                        .calendar-day {
                                            aspect-ratio: 1;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            border: 1px solid #e5e7eb;
                                            border-radius: 0.375rem;
                                            cursor: pointer;
                                            font-size: 0.875rem;
                                            background-color: #ffffff;
                                            transition: all 0.2s;
                                        }

                                        .calendar-day:hover:not(.disabled):not(.other-month) {
                                            background-color: #f0f4ff;
                                            border-color: rgb(79, 70, 229);
                                        }

                                        .calendar-day.other-month {
                                            color: #d1d5db;
                                            background-color: #fafbfc;
                                        }

                                        .calendar-day.disabled {
                                            background-color: #f3f4f6;
                                            color: #9ca3af;
                                            cursor: not-allowed;
                                            opacity: 0.5;
                                        }

                                        .calendar-day.booked {
                                            background-color: #fee2e2;
                                            color: #991b1b;
                                            border-color: #fca5a5;
                                            cursor: not-allowed;
                                        }

                                        .calendar-day.today {
                                            background-color: #ede9fe;
                                            font-weight: 600;
                                            color: rgb(79, 70, 229);
                                        }

                                        .calendar-day.selected {
                                            background-color: rgb(79, 70, 229);
                                            color: white;
                                            font-weight: 600;
                                        }
                                    </style>

                                    <script>
                                        // Global calendar state
                                        let currentDate = new Date();
                                        let allowedDays = [];
                                        let minDate = null;
                                        let maxDate = null;
                                        let selectedDate = null;
                                        let bookedDates = [];

                                        function renderCalendar() {
                                            const calendarEl = jQuery('#bookingCalendar');
                                            if (calendarEl.length === 0) return;

                                            const allowedDaysStr = calendarEl.data('allowed-days');
                                            const minDateStr = calendarEl.data('min-date');
                                            const maxDateStr = calendarEl.data('max-date');
                                            const bookedDatesStr = calendarEl.data('booked-dates');

                                            allowedDays = JSON.parse(allowedDaysStr).map(d => parseInt(d));
                                            minDate = new Date(minDateStr);
                                            maxDate = new Date(maxDateStr);
                                            // Read booked_dates from the HTML data attribute
                                            bookedDates = bookedDatesStr ? JSON.parse(bookedDatesStr) : [];
                                            console.log('renderCalendar called with booked_dates:', bookedDates);

                                                const year = currentDate.getFullYear();
                                                const month = currentDate.getMonth();
                                                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                                                    'July', 'August', 'September', 'October', 'November', 'December'];
                                                const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

                                                // Build header
                                                let html = '<div class="calendar-container">';
                                                html += '<div class="calendar-header">';
                                                html += '<button type="button" class="btn-prev">&laquo; Prev</button>';
                                                html += '<div>' + monthNames[month] + ' ' + year + '</div>';
                                                html += '<button type="button" class="btn-next">Next &raquo;</button>';
                                                html += '</div>';

                                                // Weekday headers
                                                html += '<div class="calendar-weekdays">';
                                                for (let i = 0; i < 7; i++) {
                                                    html += '<div class="calendar-weekday">' + dayNames[i] + '</div>';
                                                }
                                                html += '</div>';

                                                // Days
                                                html += '<div class="calendar-days">';
                                                const firstDay = new Date(year, month, 1).getDay();
                                                const daysInMonth = new Date(year, month + 1, 0).getDate();
                                                const daysInPrevMonth = new Date(year, month, 0).getDate();

                                                // Previous month days
                                                for (let i = firstDay - 1; i >= 0; i--) {
                                                    html += '<div class="calendar-day other-month">' + (daysInPrevMonth - i) + '</div>';
                                                }

                                                // Current month days
                                                const today = new Date();
                                                for (let day = 1; day <= daysInMonth; day++) {
                                                    const date = new Date(year, month, day);
                                                    const dayOfWeek = date.getDay();
                                                    const dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                                                    const isBooked = bookedDates.includes(dateStr);
                                                    if (isBooked) {
                                                        console.log('Booked date found:', dateStr);
                                                    }
                                                    const isDisabled = !allowedDays.includes(dayOfWeek) || date < minDate || date > maxDate || isBooked;
                                                    const isToday = date.toDateString() === today.toDateString();
                                                    const isSelected = selectedDate === dateStr;

                                                    let classes = 'calendar-day';
                                                    if (isDisabled) classes += ' disabled';
                                                    if (isBooked) classes += ' booked';
                                                    if (isToday) classes += ' today';
                                                    if (isSelected) classes += ' selected';

                                                    html += '<div class="' + classes + '" data-date="' + dateStr + '"';
                                                    html += ' data-day-of-week="' + dayOfWeek + '">';
                                                    html += day + '</div>';
                                                }

                                                // Next month days
                                                const totalCells = firstDay + daysInMonth;
                                                const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
                                                for (let i = 1; i <= remainingCells; i++) {
                                                    html += '<div class="calendar-day other-month">' + i + '</div>';
                                                }

                                                html += '</div></div>';
                                                calendarEl.html(html);

                                                // Attach event handlers
                                                jQuery('.btn-prev').click(function(e) {
                                                    e.preventDefault();
                                                    currentDate.setMonth(currentDate.getMonth() - 1);
                                                    renderCalendar();
                                                });

                                                jQuery('.btn-next').click(function(e) {
                                                    e.preventDefault();
                                                    currentDate.setMonth(currentDate.getMonth() + 1);
                                                    renderCalendar();
                                                });

                                                jQuery('.calendar-day:not(.disabled):not(.other-month)').click(function() {
                                                    const dateStr = jQuery(this).data('date');
                                                    selectedDate = dateStr;

                                                    // Update hidden input
                                                    jQuery('#requestedDateInput').val(dateStr);

                                                    // Update display
                                                    const date = new Date(dateStr + 'T00:00:00');
                                                    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                                                    jQuery('#selectedDateDisplay').text(date.toLocaleDateString('en-US', options));

                                                    // Trigger Livewire update - validation will run server-side
                                                    @this.set('requested_date', dateStr);

                                                    // Re-render to show selected state
                                                    renderCalendar();
                                                });
                                        }

                                        // Initial render when DOM is ready
                                        jQuery(document).ready(function($) {
                                            renderCalendar();
                                        });

                                        // Listen for Livewire updates and re-render calendar
                                        document.addEventListener('livewire:updated', function() {
                                            console.log('Livewire updated, re-rendering calendar');
                                            setTimeout(renderCalendar, 100);
                                        });
                                    </script>
                                @endif
                            </div>

                            <!-- Preferred Time - ALWAYS VISIBLE (Dependent on Sacrament Type) -->
                            <x-time-picker
                                label="Preferred Time"
                                wireModel="preferred_time"
                                :availableTimes="$sacrament_config['available_times'] ?? []"
                                :value="$preferred_time"
                                :placeholder="$sacrament_config_id && $sacrament_config ? '--- Select Preferred Time ---' : '--- Select a Sacrament Type First ---'"
                                :helpText="empty($sacrament_config['available_times'] ?? []) ? 'Select a sacrament type to see available time options' : null"
                                :showAvailableInfo="true"
                                required
                            />
                        </div>

                        <!-- Additional Notes -->
                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Additional Notes</label>
                            <textarea wire:model="notes" rows="3"
                                      placeholder="Any special requests or additional information"
                                      class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300 resize-none"></textarea>
                        </div>

                        <!-- Sacrament Information Card -->
                        @if($sacrament_config_id)
                        <div class="mt-6 bg-gradient-to-r from-blue-50 to-blue-100/50 border border-blue-200/50 rounded-2xl p-6 shadow-sm">

                            <!-- Binyag Info -->
                            @if($sacrament_config['sacrament_type'] === 'binyag')
                            <div>
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-blue-900 text-lg mb-2">Binyag (Baptism)</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <p class="font-semibold text-blue-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Required Documents:
                                                </p>
                                                <ul class="space-y-1 text-blue-800 text-sm">
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-blue-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Birth Certificate
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-blue-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        1 pair Ninong at Ninang
                                                    </li>
                                                </ul>
                                                <div class="mt-3 pt-2 border-t border-blue-200">
                                                    <p class="text-xs text-blue-700 font-medium">Rescheduling/Cancellation:</p>
                                                    <p class="text-xs text-blue-600">At least 1 month advance notice required</p>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-blue-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Fee:
                                                </p>
                                                <p class="text-emerald-800 font-semibold">Donation</p>
                                                <p class="text-blue-700 text-xs mt-1"><strong>Saturday:</strong> ₱500.00</p>
                                                <p class="text-blue-700 text-xs">Scheduling: At least 1 month advance</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- First Communion Info -->
                            @if($sacrament_config['sacrament_type'] === 'first_communion')
                            <div>
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-yellow-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-yellow-900 text-lg mb-2">First Communion</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <p class="font-semibold text-yellow-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Required Documents:
                                                </p>
                                                <ul class="space-y-1 text-yellow-800 text-sm">
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-yellow-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Baptismal Certificate
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-yellow-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Fee:
                                                </p>
                                                <p class="text-emerald-800 font-semibold">Donation</p>
                                                <div class="mt-3 pt-2 border-t border-yellow-200">
                                                    <p class="text-xs text-yellow-700 font-medium">Scheduling & Changes:</p>
                                                    <p class="text-xs text-yellow-600">By schedule of the Church</p>
                                                    <p class="text-xs text-yellow-600">Multiple ceremonies can be held in one day</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Confirmation Info -->
                            @if($sacrament_config['sacrament_type'] === 'confirmation')
                            <div>
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-purple-900 text-lg mb-2">Confirmation</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <p class="font-semibold text-purple-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Required Documents:
                                                </p>
                                                <ul class="space-y-1 text-purple-800 text-sm">
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-purple-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Baptismal Certificate
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-purple-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        First Communion Certificate
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-purple-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Fee:
                                                </p>
                                                <p class="text-emerald-800 font-semibold">₱200.00 Donation</p>
                                                <div class="mt-3 pt-2 border-t border-purple-200">
                                                    <p class="text-xs text-purple-700 font-medium">Scheduling & Changes:</p>
                                                    <p class="text-xs text-purple-600">By schedule of the Church</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Wedding Info -->
                            @if($sacrament_config['sacrament_type'] === 'wedding')
                            <div>
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-pink-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-pink-900 text-lg mb-2">Wedding</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <p class="font-semibold text-pink-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    Required Documents:
                                                </p>
                                                <ul class="space-y-1 text-pink-800 text-sm">
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-pink-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Baptismal Certificate
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-pink-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Confirmation Certificate
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-pink-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Birth Certificate
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-pink-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        CENOMAR
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-pink-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Marriage License
                                                    </li>
                                                    <li class="flex items-center">
                                                        <svg class="w-3 h-3 text-pink-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Sponsors
                                                    </li>
                                                </ul>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-pink-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Fee:
                                                </p>
                                                <ul class="space-y-1 text-pink-800 text-sm">
                                                    <li>• Both taga Langkaan: <span class="font-semibold text-emerald-700">₱3,000</span></li>
                                                    <li>• One not taga Langkaan: <span class="font-semibold text-emerald-700">₱4,000</span></li>
                                                    <li>• Both not taga Langkaan: <span class="font-semibold text-emerald-700">₱5,000</span></li>
                                                </ul>
                                                <div class="mt-3 pt-2 border-t border-pink-200">
                                                    <p class="text-xs text-pink-700 font-medium">Scheduling Policy:</p>
                                                    <p class="text-xs text-pink-600">Maximum 2 weddings per day (Morning & Afternoon slots)</p>
                                                    <p class="text-xs text-pink-600">At least 2 months advance notice for rescheduling</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Confession Info -->
                            @if($sacrament_config['sacrament_type'] === 'confession')
                            <div>
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-green-900 text-lg mb-2">Confession</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <p class="font-semibold text-green-900 text-sm mb-2">No Required Documents</p>
                                                <p class="text-green-800 text-sm">Walk-in basis when priest is available</p>
                                                <div class="mt-3 pt-2 border-t border-green-200">
                                                    <p class="text-xs text-green-700 font-medium">Availability:</p>
                                                    <p class="text-xs text-green-600">Any time when priest is available</p>
                                                    <p class="text-xs text-green-600">On call basis</p>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-green-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Fee:
                                                </p>
                                                <p class="text-emerald-800 font-semibold">No Fee</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Pagpapahid ng Langis Info -->
                            @if($sacrament_config['sacrament_type'] === 'pagpapahid_ng_langis')
                            <div>
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-orange-600 rounded-xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.636 6.636a9 9 0 1112.728 0M12 15.75l-1.5-1.5M12 15.75l1.5-1.5M12 15.75V21m-6-6l3-3m0 0l3 3m-3-3v12"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-orange-900 text-lg mb-2">Pagpapahid ng Langis sa May Sakit</h4>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <p class="font-semibold text-orange-900 text-sm mb-2">No Required Documents</p>
                                                <p class="text-orange-800 text-sm">For sick persons requiring spiritual care</p>
                                                <div class="mt-3 pt-2 border-t border-orange-200">
                                                    <p class="text-xs text-orange-700 font-medium">Availability:</p>
                                                    <p class="text-xs text-orange-600">Subject to pastor availability</p>
                                                    <p class="text-xs text-orange-600">Only 1 booking per day</p>
                                                    <p class="text-xs text-orange-600">On call / Emergency basis</p>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-orange-900 text-sm mb-2 flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    Fee:
                                                </p>
                                                <p class="text-emerald-800 font-semibold">No Fee</p>
                                            </div>
                                        </div>

                                        <!-- Pastor Availability Status (if date selected) -->
                                        @if($requested_date)
                                            <div class="mt-4">
                                                @if($pastor_available)
                                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                                        <div class="flex items-center">
                                                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            <span class="text-sm font-semibold text-green-800">Pastor is available on {{ \Carbon\Carbon::parse($requested_date)->format('F j, Y') }}</span>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                                        <div class="flex items-center">
                                                            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            <span class="text-sm font-semibold text-red-800">Pastor is not available on {{ \Carbon\Carbon::parse($requested_date)->format('F j, Y') }}</span>
                                                        </div>
                                                        <p class="text-xs text-red-700 mt-2 ml-7">Please select a different date.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <!-- Additional Information Section (Conditional) -->
                    @if($sacrament_config_id)
                    <div class="bg-amber-50 rounded-2xl p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6">Additional Information</h3>

                        <!-- Baptism Fields -->
                        @if($sacrament_config['sacrament_type'] === 'binyag')
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Child's Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="child_name"
                                           placeholder="Enter child's full name"
                                           class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                    @error('child_name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Birth Date <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" wire:model="birth_date"
                                           max="{{ date('Y-m-d') }}"
                                           class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                    @error('birth_date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Godparents Information <span class="text-red-500">*</span>
                                </label>

                                @foreach($godparents_list as $index => $godparent)
                                    <div class="flex gap-4 mb-4 items-start">
                                        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <input type="text" wire:model="godparents_list.{{ $index }}.name"
                                                       placeholder="Full Name"
                                                       class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                                @error("godparents_list.{$index}.name")
                                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <input type="text" wire:model="godparents_list.{{ $index }}.relationship"
                                                       placeholder="Relationship"
                                                       class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                            </div>
                                            <div>
                                                <input type="text" wire:model="godparents_list.{{ $index }}.contact"
                                                       placeholder="Contact Information"
                                                       class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                            </div>
                                        </div>
                                        @if(count($godparents_list) > 1)
                                            <button type="button" wire:click="removeGodparent({{ $index }})"
                                                    class="mt-3 p-2 text-red-600 hover:text-red-800 hover:bg-red-100 rounded-lg transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                @endforeach

                                <button type="button" wire:click="addGodparent"
                                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-primary-700 bg-primary-100 rounded-lg hover:bg-primary-200 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add Another Godparent
                                </button>
                                
                                @error('godparents')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        @endif

                        <!-- Wedding Fields -->
                        @if($sacrament_config['sacrament_type'] === 'wedding')
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Bride's Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="bride_name"
                                           placeholder="Enter bride's full name"
                                           class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                    @error('bride_name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <!-- Bride Taga Langkaan Status -->
                                    <div class="mt-3">
                                        <label class="flex items-center">
                                            <input type="checkbox" wire:model.live="bride_taga_langkaan"
                                                   class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                                            <span class="ml-2 text-sm text-gray-700">Bride is taga Langkaan</span>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Groom's Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="groom_name"
                                           placeholder="Enter groom's full name"
                                           class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                    @error('groom_name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <!-- Groom Taga Langkaan Status -->
                                    <div class="mt-3">
                                        <label class="flex items-center">
                                            <input type="checkbox" wire:model.live="groom_taga_langkaan"
                                                   class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                                            <span class="ml-2 text-sm text-gray-700">Groom is taga Langkaan</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Wedding Sponsors <span class="text-red-500">*</span>
                                </label>
                                <textarea wire:model="sponsors" rows="4"
                                          placeholder="List the wedding sponsors"
                                          class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300 resize-none"></textarea>
                                @error('sponsors')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        @endif

                        <!-- General Special Requests -->
                        @if($sacrament_config['sacrament_type'] && $sacrament_config['sacrament_type'] !== 'binyag' && $sacrament_config['sacrament_type'] !== 'wedding')
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Special Requests</label>
                            <textarea wire:model="special_requests" rows="4"
                                      placeholder="Any special requests or additional information"
                                      class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300 resize-none"></textarea>
                        </div>
                        @endif

                        <!-- Church Policies Information -->
                        <div class="mt-6 bg-indigo-50 border border-indigo-200 rounded-2xl p-6">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-indigo-900 text-lg mb-3">Church Policies & Information</h4>
                                    <div class="space-y-3 text-sm text-indigo-800">
                                        <div>
                                            <p class="font-semibold">Scheduling Policies:</p>
                                            <ul class="list-disc list-inside ml-4 mt-1 space-y-1">
                                                <li><strong>Binyag (Baptism):</strong> Multiple ceremonies per day; ₱500 fee on Saturdays</li>
                                                <li><strong>Kasal (Wedding):</strong> Maximum 2 per day (Morning & Afternoon slots)</li>
                                                <li><strong>Pagpapahid ng Langis:</strong> Subject to pastor availability (1 per day)</li>
                                            </ul>
                                        </div>
                                        <div>
                                            <p class="font-semibold">Important Reminders:</p>
                                            <ul class="list-disc list-inside ml-4 mt-1 space-y-1">
                                                <li>All required documents must be submitted before the ceremony</li>
                                                <li>Rescheduling and cancellation policies vary by sacrament type</li>
                                                <li>Contact the church office for any special arrangements</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Sponsors & Requirements Section -->
                    <div class="bg-purple-50 rounded-2xl p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6">Sponsors & Requirements</h3>

                        <!-- Sponsors/Godparents -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Sponsors/Godparents</label>

                            @foreach($sponsor_list as $index => $sponsor)
                                <div class="flex gap-4 mb-4 items-start">
                                    <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <input type="text" wire:model="sponsor_list.{{ $index }}.name"
                                                   placeholder="Full Name"
                                                   class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                        </div>
                                        <div>
                                            <input type="text" wire:model="sponsor_list.{{ $index }}.relationship"
                                                   placeholder="Relationship"
                                                   class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                        </div>
                                        <div>
                                            <input type="text" wire:model="sponsor_list.{{ $index }}.contact"
                                                   placeholder="Contact Information"
                                                   class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                        </div>
                                    </div>
                                    @if(count($sponsor_list) > 1)
                                        <button type="button" wire:click="removeSponsor({{ $index }})"
                                                class="mt-3 p-2 text-red-600 hover:text-red-800 hover:bg-red-100 rounded-lg transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            @endforeach

                            <button type="button" wire:click="addSponsor"
                                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-primary-700 bg-primary-100 rounded-lg hover:bg-primary-200 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Another Sponsor
                            </button>
                        </div>

                        <!-- File Upload -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Upload Required Documents</label>
                            <input type="file" wire:model="requirements" multiple
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                            <p class="mt-2 text-sm text-gray-500">Upload required documents (PDF, JPG, PNG). Max 10MB per file.</p>
                            @error('requirements.*')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Pricing Information -->
                    @if($sacrament_config_id)
                        <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                <div class="text-center">
                                    @if($calculated_amount === 0)
                                        <span class="text-green-800 font-bold text-lg">No Fee Required</span>
                                        <p class="text-green-700 text-sm mt-1">This sacrament is provided free of charge.</p>
                                    @elseif($calculated_amount === null && in_array($sacrament_config['sacrament_type'], ['binyag', 'first_communion']))
                                        <span class="text-green-800 font-bold text-lg">Donation Based</span>
                                        <p class="text-green-700 text-sm mt-1">Amount is based on your voluntary donation.</p>
                                    @elseif($calculated_amount)
                                        <span class="text-green-800 font-bold text-lg">Estimated Fee: ₱{{ number_format($calculated_amount, 2) }}</span>
                                        <p class="text-green-700 text-sm mt-1">
                                            @if($sacrament_config['sacrament_type'] === 'wedding')
                                                Final amount depends on both partners' taga Langkaan status.
                                            @else
                                                Final amount may vary based on additional requirements.
                                            @endif
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div class="flex justify-center pt-6 border-t border-gray-200">
                        <button type="submit"
                                class="inline-flex px-3 mt-3 items-center px-12 py-4 border border-transparent text-lg font-semibold rounded-xl text-white bg-gradient-to-r from-primary-600 to-primary-700 focus:outline-none focus:ring-4 focus:ring-green-500/50 shadow-xl transform hover:scale-105 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                                wire:loading.attr="disabled"
                                wire:target="submit"
                                @if($errors->has('requested_date')) disabled @endif>
                            <svg wire:loading.remove wire:target="submit" class="mr-3 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <svg wire:loading wire:target="submit" class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="submit">Submit Booking Request</span>
                            <span wire:loading wire:target="submit">Processing...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<x-filament-actions::modals />
