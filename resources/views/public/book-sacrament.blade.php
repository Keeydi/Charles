<x-layouts.app title="Book a Sacrament">
    <div class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-6 sm:py-8 lg:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-2xl rounded-2xl sm:rounded-3xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 text-white">
                <h1 class="text-2xl sm:text-3xl font-bold text-center">Book a Sacrament</h1>
                <p class="text-center text-primary-100 mt-2 text-sm sm:text-base">Complete all required information</p>
            </div>

            <!-- Form Content -->
            <div class="px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded">
                        <h3 class="text-red-800 font-semibold mb-2">Please fix the following errors:</h3>
                        <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" class="space-y-8">
                    @csrf

                    <!-- Sacrament Information Section -->
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6">Sacrament Information</h3>

                        <!-- Requirements Card -->
                        <div id="requirementsCard" class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-6 mb-6" style="display: none;">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-yellow-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-yellow-900 mb-3">📋 Required Documents</h4>
                                    <div id="requirementsList" class="text-yellow-900">
                                        <!-- Requirements will be inserted here -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Booking Policies Card -->
                        <div id="policiesCard" class="bg-blue-50 border-2 border-blue-200 rounded-xl p-6 mb-6" style="display: none;">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-blue-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-blue-900 mb-3">📋 Booking Policies</h4>
                                    <div id="policiesList" class="text-blue-900">
                                        <!-- Policies will be inserted here -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Sacrament Type -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Sacrament Type <span class="text-red-500">*</span>
                                </label>
                                <select name="sacrament_type" id="sacramentType" class="w-full appearance-none bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300" required>
                                    <option value="">Select a sacrament</option>
                                    @foreach($sacraments as $value => $label)
                                        <option value="{{ $value }}" @selected(old('sacrament_type') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('sacrament_type')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Number of People -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Number of People <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="number_of_people" min="1" max="200" value="{{ old('number_of_people', 1) }}" class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300" required>
                                @error('number_of_people')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Requested Date with Calendar -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Requested Date <span class="text-red-500">*</span>
                                </label>

                                <!-- Calendar Container -->
                                <div id="bookingCalendar"
                                     data-allowed-days='[]'
                                     data-min-date="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                     data-max-date="{{ date('Y-m-d', strtotime('+12 months')) }}"
                                     style="font-size: 0.875rem; display: none;">
                                </div>

                                <!-- Selected Date Display -->
                                <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-4">
                                    <p class="text-sm text-blue-700">
                                        <span class="font-semibold">Selected Date:</span>
                                        <span id="selectedDateDisplay" class="ml-2">
                                            @if(old('requested_date'))
                                                {{ \Carbon\Carbon::parse(old('requested_date'))->format('l, F j, Y') }}
                                            @else
                                                <span class="text-blue-500">No date selected</span>
                                            @endif
                                        </span>
                                    </p>
                                </div>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" id="requestedDateInput" name="requested_date" value="{{ old('requested_date', '') }}" required>

                                @error('requested_date')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <!-- Available Days Info (shown via jQuery) -->
                                <div id="allowedDaysInfo" class="mt-4 text-sm text-blue-600 bg-blue-50 border border-blue-200 rounded-lg p-3" style="display: none;">
                                    <div class="flex items-center mb-2">
                                        <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span class="font-semibold">Available Days:</span>
                                    </div>
                                    <p id="allowedDaysList"></p>
                                    <p class="text-xs text-blue-500 mt-2">Grayed out dates are unavailable</p>
                                </div>
                            </div>

                            <!-- Preferred Time (non-wedding) -->
                            <div id="preferredTimeDiv" style="display: none;">
                                <x-time-picker
                                    id="preferredTime"
                                    name="preferred_time"
                                    label="Preferred Time"
                                    :availableTimes="[]"
                                    :value="old('preferred_time')"
                                    placeholder="Select preferred time"
                                    :showAvailableInfo="true"
                                    required
                                />
                            </div>

                            <!-- Wedding Time Slot (dropdown like preferred time) -->
                            <div id="weddingTimeDiv" style="display: none;" class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    Wedding Time Slot <span class="text-red-500">*</span>
                                </label>
                                <select id="weddingTimeSelect" name="time_slot"
                                        class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300">
                                    <option value="">Select wedding time slot</option>
                                </select>
                                @error('time_slot')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Additional Notes</label>
                            <textarea name="notes" rows="3" placeholder="Any special requests or additional information" class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300 resize-none">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Sacrament Info Cards -->
                        <div id="sacramentInfoCards" class="mt-6"></div>
                    </div>

                    <!-- Additional Information Section (Dynamic) -->
                    <div id="additionalInfoSection" style="display: none;" class="bg-amber-50 rounded-2xl p-6">
                        <h3 id="additionalInfoTitle" class="text-xl font-semibold text-gray-900 mb-6">Additional Information</h3>
                        <!-- Dynamic form fields will be inserted here -->
                        <div id="dynamicFieldsContainer" class="space-y-6"></div>
                    </div>

                    <!-- Sponsors / Godparents Repeater Sections -->
                    <div id="baptismSponsorsSection" style="display: none;" class="mt-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Godparents <span class="text-red-500">*</span>
                        </label>
                        <div id="godparentsContainer" class="space-y-4">
                            <!-- Godparent entries will be dynamically added here -->
                        </div>
                        <button type="button" id="addGodparentBtn" class="mt-4 inline-flex items-center px-4 py-2 text-sm font-medium text-primary-700 bg-primary-100 rounded-lg hover:bg-primary-200 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Another Godparent
                        </button>
                        <!-- Hidden textarea used for backend validation/storage -->
                        <textarea id="godparentsHidden" name="godparents" class="hidden"></textarea>
                    </div>

                    <div id="weddingSponsorsSection" style="display: none;" class="mt-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Sponsors <span class="text-red-500">*</span>
                        </label>
                        <div id="sponsorsContainer" class="space-y-4">
                            <!-- Sponsor entries will be dynamically added here -->
                        </div>
                        <button type="button" id="addSponsorBtn" class="mt-4 inline-flex items-center px-4 py-2 text-sm font-medium text-primary-700 bg-primary-100 rounded-lg hover:bg-primary-200 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Another Sponsor
                        </button>
                        <!-- Hidden textarea used for backend validation/storage -->
                        <textarea id="sponsorsHidden" name="sponsors" class="hidden"></textarea>
                    </div>

                    <!-- Pricing Information (shown after Godparents/Sponsors) -->
                    <div id="pricingSection" style="display: none;" class="mt-6 bg-green-50 border border-green-200 rounded-xl p-6">
                        <div class="flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            <div id="pricingContent" class="text-center"></div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-center pt-6 border-t border-gray-200">
                        <button type="submit" class="inline-flex px-12 py-4 border border-transparent text-lg font-semibold rounded-xl text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-500/50 shadow-xl transform hover:scale-105 transition-all duration-200">
                            <svg class="mr-3 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Submit Booking Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- jQuery + Calendar Script -->
<script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
<script>
    jQuery(document).ready(function($) {
        // Embed sacrament configs and field definitions from server
        const sacramentConfigs = @json($sacramentConfigs);
        const fieldDefinitions = @json($sacramentFieldDefinitions);
        const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const oldFormData = @json(old());

        let currentDate = new Date();
        let allowedDays = [];
        let selectedDate = @json(old('requested_date') ? \Carbon\Carbon::parse(old('requested_date'))->format('Y-m-d') : null);
        let currentSacrament = @json(old('sacrament_type'));

        // Calendar styles
        const calendarStyles = `
            .calendar-container { background: white; border: 2px solid #e5e7eb; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1rem; }
            .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-weight: 600; color: #374151; }
            .calendar-header button { background-color: rgb(79, 70, 229); color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.375rem; cursor: pointer; font-size: 0.875rem; }
            .calendar-header button:hover { background-color: rgb(67, 56, 202); }
            .calendar-weekdays { display: grid; grid-template-columns: repeat(7, 1fr); gap: 0.5rem; margin-bottom: 0.5rem; }
            .calendar-weekday { text-align: center; font-weight: 600; font-size: 0.75rem; color: #6b7280; padding: 0.5rem; }
            .calendar-days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 0.5rem; }
            .calendar-day { aspect-ratio: 1; display: flex; align-items: center; justify-content: center; border: 1px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; font-size: 0.875rem; background-color: #ffffff; transition: all 0.2s; }
            .calendar-day:hover:not(.disabled):not(.other-month) { background-color: #f0f4ff; border-color: rgb(79, 70, 229); }
            .calendar-day.other-month { color: #d1d5db; background-color: #fafbfc; }
            .calendar-day.disabled { background-color: #f3f4f6; color: #9ca3af; cursor: not-allowed; opacity: 0.5; }
            .calendar-day.today { background-color: #ede9fe; font-weight: 600; color: rgb(79, 70, 229); }
            .calendar-day.selected { background-color: rgb(79, 70, 229); color: white; font-weight: 600; }
        `;
        $('<style>').text(calendarStyles).appendTo('head');

        function renderCalendar() {
            const calendarEl = $('#bookingCalendar');
            if (calendarEl.length === 0) return;

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'];

            let html = '<div class="calendar-container">';
            html += '<div class="calendar-header">';
            html += '<button type="button" class="btn-prev">&laquo; Prev</button>';
            html += '<div>' + monthNames[month] + ' ' + year + '</div>';
            html += '<button type="button" class="btn-next">Next &raquo;</button>';
            html += '</div>';

            // Weekday headers
            html += '<div class="calendar-weekdays">';
            for (let i = 0; i < 7; i++) {
                html += '<div class="calendar-weekday">' + dayNames[i].substring(0, 3) + '</div>';
            }
            html += '</div>';

            // Days
            html += '<div class="calendar-days">';
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();
            const minDate = new Date($('#bookingCalendar').data('min-date'));
            const maxDate = new Date($('#bookingCalendar').data('max-date'));

            // Previous month days
            for (let i = firstDay - 1; i >= 0; i--) {
                html += '<div class="calendar-day other-month">' + (daysInPrevMonth - i) + '</div>';
            }

            // Current month days
            const today = new Date();
            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(year, month, day);
                const dayOfWeek = date.getDay();
                const isDisabled = !allowedDays.includes(dayOfWeek) || date < minDate || date > maxDate;
                const isToday = date.toDateString() === today.toDateString();
                const dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                const isSelected = selectedDate === dateStr;

                let classes = 'calendar-day';
                if (isDisabled) classes += ' disabled';
                if (isToday) classes += ' today';
                if (isSelected) classes += ' selected';

                html += '<div class="' + classes + '" data-date="' + dateStr + '">' + day + '</div>';
            }

            // Next month days
            const totalCells = firstDay + daysInMonth;
            const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
            for (let i = 1; i <= remainingCells; i++) {
                html += '<div class="calendar-day other-month">' + i + '</div>';
            }

            html += '</div></div>';
            calendarEl.html(html);

            // Event handlers
            $('.btn-prev').click(function(e) {
                e.preventDefault();
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            $('.btn-next').click(function(e) {
                e.preventDefault();
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            $('.calendar-day:not(.disabled):not(.other-month)').click(function() {
                const dateStr = $(this).data('date');
                selectedDate = dateStr;
                $('#requestedDateInput').val(dateStr);

                const date = new Date(dateStr + 'T00:00:00');
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                $('#selectedDateDisplay').text(date.toLocaleDateString('en-US', options));

                renderCalendar();
            });
        }

        // Handle sacrament type change
        $('#sacramentType').change(function() {
            const sacramentType = $(this).val();
            if (!sacramentType) {
                $('#requirementsCard').hide();
                return;
            }

            currentSacrament = sacramentType;
            currentDate = new Date();
            selectedDate = null;

            // Get config from embedded data
            const config = sacramentConfigs[sacramentType];
            if (!config) {
                console.error('Config not found for sacrament:', sacramentType);
                return;
            }

            // Display requirements and policies
            displayRequirements(config);
            displayBookingPolicies(config);

            // Update allowed days - parse if it's a string (JSON from database)
            let daysData = config.allowed_days;

            if (typeof daysData === 'string') {
                try {
                    daysData = JSON.parse(daysData);
                } catch (e) {
                    daysData = [];
                }
            }

            // If no allowed_days configured:
            // - For baptism (binyag), default to Saturday (6) and Sunday (0)
            // - Otherwise, allow all days (0–6)
            if (!Array.isArray(daysData) || daysData.length === 0) {
                if (sacramentType === 'binyag') {
                    daysData = [6, 0];
                } else {
                    daysData = [0, 1, 2, 3, 4, 5, 6];
                }
            }

            allowedDays = (daysData || []).map(d => parseInt(d));
            $('#bookingCalendar').data('allowed-days', JSON.stringify(allowedDays));

            // Render dynamic fields based on sacrament type
            renderDynamicFields(sacramentType);

            // Show/hide time sections based on sacrament type
            $('#preferredTimeDiv').hide();
            $('#weddingTimeDiv').hide();

            if (sacramentType === 'wedding') {
                $('#weddingTimeDiv').show();
            } else {
                $('#preferredTimeDiv').show();
            }

            // Update calendar and pricing
            $('#bookingCalendar').show();
            renderCalendar();
            updatePricing(config, sacramentType);
            updateAllowedDaysInfo(config);
            updateAvailableTimes(config, sacramentType);

            // For wedding, update pricing when taga_langkaan checkboxes change
            if (sacramentType === 'wedding') {
                $('input[name="bride_taga_langkaan"], input[name="groom_taga_langkaan"]').on('change', function() {
                    updatePricing(config, sacramentType);
                });
            }
        });

        // Initialize godparents and sponsors containers
        let godparentIndex = 0;
        let sponsorIndex = 0;

        function addGodparentEntry() {
            const container = $('#godparentsContainer');
            const index = godparentIndex++;
            const entryHtml = `
                <div class="godparent-entry bg-gray-50 p-4 rounded-xl border-2 border-gray-200" data-index="${index}">
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-semibold text-gray-600">Godparent ${index + 1}</label>
                        <button type="button" class="remove-godparent-btn p-1 text-red-600 hover:text-red-800 hover:bg-red-100 rounded transition-colors" data-index="${index}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex flex-row gap-4" style="display: flex; flex-direction: row;">
                        <input type="text"
                               class="godparent-name flex-1 bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200"
                               placeholder="Full Name"
                               data-index="${index}"
                               style="flex: 1;">
                        <input type="text"
                               class="godparent-relationship flex-1 bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200"
                               placeholder="Relationship"
                               data-index="${index}"
                               style="flex: 1;">
                        <input type="text"
                               class="godparent-contact flex-1 bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200"
                               placeholder="Contact Information"
                               data-index="${index}"
                               style="flex: 1;">
                    </div>
                </div>
            `;
            container.append(entryHtml);
            syncBaptismGodparents();
        }

        function addSponsorEntry() {
            const container = $('#sponsorsContainer');
            const index = sponsorIndex++;
            const entryHtml = `
                <div class="sponsor-entry bg-gray-50 p-4 rounded-xl border-2 border-gray-200" data-index="${index}">
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-semibold text-gray-600">Sponsor ${index + 1}</label>
                        <button type="button" class="remove-sponsor-btn p-1 text-red-600 hover:text-red-800 hover:bg-red-100 rounded transition-colors" data-index="${index}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex flex-row gap-4" style="display: flex; flex-direction: row;">
                        <input type="text"
                               class="sponsor-name flex-1 bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200"
                               placeholder="Full Name"
                               data-index="${index}"
                               style="flex: 1;">
                        <input type="text"
                               class="sponsor-relationship flex-1 bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200"
                               placeholder="Relationship"
                               data-index="${index}"
                               style="flex: 1;">
                        <input type="text"
                               class="sponsor-contact flex-1 bg-white border-2 border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-900 focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200"
                               placeholder="Contact Information"
                               data-index="${index}"
                               style="flex: 1;">
                    </div>
                </div>
            `;
            container.append(entryHtml);
            syncWeddingSponsors();
        }

        // Add first entry when section is shown
        $(document).on('click', '#addGodparentBtn', function() {
            addGodparentEntry();
        });

        $(document).on('click', '#addSponsorBtn', function() {
            addSponsorEntry();
        });

        // Remove entry handlers
        $(document).on('click', '.remove-godparent-btn', function() {
            const entry = $(this).closest('.godparent-entry');
            if ($('.godparent-entry').length > 1) {
                entry.remove();
                syncBaptismGodparents();
            }
        });

        $(document).on('click', '.remove-sponsor-btn', function() {
            const entry = $(this).closest('.sponsor-entry');
            if ($('.sponsor-entry').length > 1) {
                entry.remove();
                syncWeddingSponsors();
            }
        });

        // Keep hidden godparents/sponsors fields in sync with inputs
        $(document).on('input', '.godparent-name, .godparent-relationship, .godparent-contact', function () {
            syncBaptismGodparents();
        });

        $(document).on('input', '.sponsor-name, .sponsor-relationship, .sponsor-contact', function () {
            syncWeddingSponsors();
        });

        function displayRequirements(config) {
            // Required documents can be HTML from RichEditor or empty
            let docs = config.required_documents;

            if (!docs || docs.length === 0) {
                $('#requirementsCard').hide();
                return;
            }

            // Display HTML content directly (from RichEditor)
            // The HTML is sanitized by Filament before saving
            $('#requirementsList').html(docs);
            $('#requirementsCard').show();
        }

        function displayBookingPolicies(config) {
            // Booking policies may be stored as plain text or as an object/array (JSON)
            let policies = config.booking_policies;

            // Normalize to a displayable string
            if (!policies) {
                $('#policiesCard').hide();
                return;
            }

            if (typeof policies === 'object') {
                // If it's an object/array, join non-empty values as separate lines
                const values = Object.values(policies)
                    .filter(v => typeof v === 'string' && v.trim().length > 0);

                if (values.length === 0) {
                    $('#policiesCard').hide();
                    return;
                }

                policies = values.join('\n');
            } else if (typeof policies !== 'string') {
                // Fallback: convert other types to string
                policies = String(policies);
            }

            if (policies.trim().length === 0) {
                $('#policiesCard').hide();
                return;
            }

            // Display plain text with line breaks preserved and HTML escaped
            let policiesHTML = '<p class="text-blue-900 whitespace-pre-wrap">' +
                               policies.replace(/</g, '&lt;').replace(/>/g, '&gt;') +
                               '</p>';
            $('#policiesList').html(policiesHTML);
            $('#policiesCard').show();
        }

        function renderDynamicFields(sacramentType) {
            const container = $('#dynamicFieldsContainer');
            const sectionTitle = $('#additionalInfoTitle');
            container.empty();

            // Check if sacrament has field definitions
            if (!fieldDefinitions[sacramentType]) {
                $('#additionalInfoSection').hide();
                return;
            }

            const definition = fieldDefinitions[sacramentType];
            const fields = definition.fields || {};

            // Update section title
            if (definition.section_title) {
                sectionTitle.text(definition.section_title);
            }

            // Create field grid
            let fieldsHTML = '<div class="grid grid-cols-1 md:grid-cols-2 gap-6">';
            let fullWidthFields = '';

            // First pass: render text, date, and checkbox fields
            Object.entries(fields).forEach(function([fieldName, fieldDef]) {
                const gridClass = fieldDef.grid_cols || 'md:col-span-1';
                const isFullWidth = fieldDef.grid_cols && fieldDef.grid_cols.includes('col-span-full');
                const oldValue = oldFormData[fieldName] || '';
                const isRequired = fieldDef.required ? ' <span class="text-red-500">*</span>' : '';

                if (fieldDef.type === 'text') {
                    let html = '<div class="' + gridClass + '">';
                    html += '<label class="block text-sm font-semibold text-gray-700 mb-3">' + fieldDef.label + isRequired + '</label>';
                    html += '<input type="text" name="' + fieldName + '" placeholder="' + (fieldDef.placeholder || '') + '" value="' + oldValue + '" class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300"' + (fieldDef.required ? ' required' : '') + '>';
                    html += '<div class="error-message text-sm text-red-600 mt-2"></div>';
                    html += '</div>';

                    if (isFullWidth) {
                        fullWidthFields += html;
                    } else {
                        fieldsHTML += html;
                    }
                } else if (fieldDef.type === 'date') {
                    let html = '<div class="' + gridClass + '">';
                    html += '<label class="block text-sm font-semibold text-gray-700 mb-3">' + fieldDef.label + isRequired + '</label>';
                    html += '<input type="date" name="' + fieldName + '" value="' + oldValue + '" class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300"' + (fieldDef.required ? ' required' : '') + '';
                    if (fieldDef.attributes && fieldDef.attributes.max) {
                        html += ' max="' + fieldDef.attributes.max + '"';
                    }
                    html += '><div class="error-message text-sm text-red-600 mt-2"></div>';
                    html += '</div>';

                    if (isFullWidth) {
                        fullWidthFields += html;
                    } else {
                        fieldsHTML += html;
                    }
                } else if (fieldDef.type === 'checkbox') {
                    let html = '<div class="' + gridClass + '">';
                    html += '<label class="flex items-center mt-8">';
                    html += '<input type="checkbox" name="' + fieldName + '" value="1" class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring"' + (oldValue ? ' checked' : '') + '>';
                    html += '<span class="ml-2 text-sm text-gray-700">' + fieldDef.label + '</span>';
                    html += '</label>';
                    html += '</div>';

                    fieldsHTML += html;
                }
            });

            fieldsHTML += '</div>';

            // Second pass: add full-width textarea fields
            Object.entries(fields).forEach(function([fieldName, fieldDef]) {
                if (fieldDef.type === 'textarea') {
                    // Skip textarea rendering for godparents/sponsors – they use custom repeater UI
                    if (fieldName === 'godparents' || fieldName === 'sponsors') {
                        return;
                    }
                    const oldValue = oldFormData[fieldName] || '';
                    const isRequired = fieldDef.required ? ' <span class="text-red-500">*</span>' : '';

                    let html = '<div>';
                    html += '<label class="block text-sm font-semibold text-gray-700 mb-3">' + fieldDef.label + isRequired + '</label>';
                    html += '<textarea name="' + fieldName + '" rows="' + (fieldDef.rows || 4) + '" placeholder="' + (fieldDef.placeholder || '') + '" class="w-full bg-white border-2 border-gray-200 rounded-xl px-4 py-3 text-gray-900 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/10 transition-all duration-200 hover:border-gray-300 resize-none"' + (fieldDef.required ? ' required' : '') + '>' + oldValue + '</textarea>';
                    html += '<div class="error-message text-sm text-red-600 mt-2"></div>';
                    html += '</div>';

                    fullWidthFields += html;
                }
            });

            // Combine and insert HTML
            let finalHTML = fieldsHTML;
            if (fullWidthFields) {
                finalHTML += fullWidthFields;
            }

            container.html(finalHTML);
            $('#additionalInfoSection').show();

            // Show/hide simple sponsors sections based on sacrament type
            if (sacramentType === 'binyag') {
                $('#baptismSponsorsSection').show();
                $('#weddingSponsorsSection').hide();
                // Initialize with one godparent entry if container is empty
                if ($('#godparentsContainer .godparent-entry').length === 0) {
                    addGodparentEntry();
                }
            } else if (sacramentType === 'wedding') {
                $('#baptismSponsorsSection').hide();
                $('#weddingSponsorsSection').show();
                // Initialize with one sponsor entry if container is empty
                if ($('#sponsorsContainer .sponsor-entry').length === 0) {
                    addSponsorEntry();
                }
            } else {
                $('#baptismSponsorsSection').hide();
                $('#weddingSponsorsSection').hide();
            }
        }

        function syncBaptismGodparents() {
            const godparents = [];
            $('.godparent-entry').each(function() {
                const name = $(this).find('.godparent-name').val()?.trim() || '';
                const relationship = $(this).find('.godparent-relationship').val()?.trim() || '';
                const contact = $(this).find('.godparent-contact').val()?.trim() || '';
                
                if (name) {
                    godparents.push({
                        name: name,
                        relationship: relationship,
                        contact: contact
                    });
                }
            });
            
            // Store as JSON for backend processing
            $('#godparentsHidden').val(JSON.stringify(godparents));
        }

        function syncWeddingSponsors() {
            const sponsors = [];
            $('.sponsor-entry').each(function() {
                const name = $(this).find('.sponsor-name').val()?.trim() || '';
                const relationship = $(this).find('.sponsor-relationship').val()?.trim() || '';
                const contact = $(this).find('.sponsor-contact').val()?.trim() || '';
                
                if (name) {
                    sponsors.push({
                        name: name,
                        relationship: relationship,
                        contact: contact
                    });
                }
            });
            
            // Store as JSON for backend processing
            $('#sponsorsHidden').val(JSON.stringify(sponsors));
        }

        function updateAllowedDaysInfo(config) {
            // Parse allowed_days if it's a string (JSON from database)
            let days = config.allowed_days;
            if (typeof days === 'string') {
                try {
                    days = JSON.parse(days);
                } catch (e) {
                    days = [];
                }
            }

            if (days && days.length > 0) {
                const allowedDayNames = days.map(d => dayNames[parseInt(d)]).join(', ');
                $('#allowedDaysList').text(allowedDayNames);
                $('#allowedDaysInfo').show();
            } else {
                $('#allowedDaysInfo').hide();
            }
        }

        function updateAvailableTimes(config, sacramentType) {
            // Parse available_times if it's a string (JSON from database)
            let times = config.available_times;
            if (typeof times === 'string') {
                try {
                    times = JSON.parse(times);
                } catch (e) {
                    times = [];
                }
            }

            // Baptism (binyag) special case: default fixed slots if none configured
            if (sacramentType === 'binyag' && (!times || times.length === 0)) {
                times = [
                    { day: 6, time: '09:00', label: 'Saturday 9:00 AM' },
                    { day: 0, time: '10:30', label: 'Sunday 10:30 AM' },
                ];
            }

            // For preferred time (non-wedding sacraments)
            if (times && times.length > 0 && sacramentType !== 'wedding') {
                let html = '<option value="">Select preferred time</option>';
                times.forEach(function(timeObj) {
                    // Handle both string format and object format
                    if (typeof timeObj === 'string') {
                        html += '<option value="' + timeObj + '">' + timeObj + '</option>';
                    } else if (typeof timeObj === 'object' && timeObj.time) {
                        // Object format with time, label, is_available
                        if (timeObj.is_available !== false) {
                            const label = timeObj.label ? timeObj.label + ' (' + timeObj.time + ')' : timeObj.time;
                            html += '<option value="' + timeObj.time + '">' + label + '</option>';
                        }
                    }
                });
                $('#preferredTime').html(html);

                // Set previously selected value if exists
                const oldTime = @json(old('preferred_time'));
                if (oldTime) {
                    $('#preferredTime').val(oldTime);
                }
            }

            // For wedding time slots (use dropdown similar to preferred time)
            if (sacramentType === 'wedding') {
                let optionsHtml = '<option value=\"\">Select wedding time slot</option>';

                if (times && times.length > 0) {
                    times.forEach(function(timeObj) {
                        // Handle both string and object formats for wedding
                        if (typeof timeObj === 'string') {
                            const label = timeObj.charAt(0).toUpperCase() + timeObj.slice(1);
                            optionsHtml += '<option value=\"' + timeObj + '\">' + label + ' slot</option>';
                        } else if (typeof timeObj === 'object' && timeObj.time) {
                            const label = timeObj.label || timeObj.time;
                            optionsHtml += '<option value=\"' + timeObj.time + '\">' + label + '</option>';
                        }
                    });
                } else {
                    // Default wedding slots
                    optionsHtml += '<option value=\"morning\">Morning (9:00 AM)</option>';
                    optionsHtml += '<option value=\"afternoon\">Afternoon (3:00 PM)</option>';
                }

                $('#weddingTimeSelect').html(optionsHtml);

                // Set previously selected value if exists
                const oldTimeSlot = @json(old('time_slot'));
                if (oldTimeSlot) {
                    $('#weddingTimeSelect').val(oldTimeSlot);
                }
            }
        }

        function updatePricing(config, sacramentType) {
            if (!config.pricing) {
                $('#pricingSection').hide();
                return;
            }

            // Parse pricing if it's a string (JSON from database)
            let pricing = config.pricing;
            if (typeof pricing === 'string') {
                try {
                    pricing = JSON.parse(pricing);
                } catch (e) {
                    pricing = 0;
                }
            }

            let priceHtml = '';

            if (sacramentType === 'wedding') {
                // For wedding, show pricing based on taga_langkaan selections
                let brideTaga = $('input[name="bride_taga_langkaan"]').is(':checked');
                let groomTaga = $('input[name="groom_taga_langkaan"]').is(':checked');
                let selectedPrice = 0;

                if (brideTaga && groomTaga) {
                    selectedPrice = pricing.both_taga_langkaan || 0;
                    priceHtml = '<span class="text-green-800 font-bold text-lg">Estimated Fee: ₱' + selectedPrice.toFixed(2) + '</span>';
                    priceHtml += '<p class="text-sm text-green-600 mt-2">Both bride and groom are taga Langkaan</p>';
                } else if (brideTaga || groomTaga) {
                    selectedPrice = pricing.one_taga_langkaan || 0;
                    priceHtml = '<span class="text-green-800 font-bold text-lg">Estimated Fee: ₱' + selectedPrice.toFixed(2) + '</span>';
                    priceHtml += '<p class="text-sm text-green-600 mt-2">One of the couple is taga Langkaan</p>';
                } else {
                    selectedPrice = pricing.both_not_taga_langkaan || 0;
                    priceHtml = '<span class="text-green-800 font-bold text-lg">Estimated Fee: ₱' + selectedPrice.toFixed(2) + '</span>';
                    priceHtml += '<p class="text-sm text-green-600 mt-2">Neither is taga Langkaan</p>';
                }
            } else {
                // For other sacraments, use standard pricing
                let price = (typeof pricing === 'object') ? (pricing.standard || 0) : pricing || 0;
                priceHtml = '<span class="text-green-800 font-bold text-lg">Estimated Fee: ₱' + price.toFixed(2) + '</span>';

                // Add note if free
                if (price === 0) {
                    priceHtml += '<p class="text-sm text-green-600 mt-2">Donation-based (Free)</p>';
                }
            }

            $('#pricingContent').html(priceHtml);
            $('#pricingSection').show();
        }

        // Initialize if sacrament already selected
        if (currentSacrament) {
            $('#sacramentType').val(currentSacrament).trigger('change');
        } else if (!currentSacrament && currentDate !== new Date()) {
            // If page loaded but no sacrament selected, hide requirements
            $('#requirementsCard').hide();
        }
    });
</script>
        </div>
    </div>
</x-layouts.app>
