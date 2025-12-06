<x-layouts.app title="Mass Schedule - Saint Paul Parish Church">
    <!-- Hero Section -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">Mass Schedule</h1>
            <p class="text-xl md:text-2xl text-primary-100 mb-8 max-w-3xl mx-auto">
                Join us for worship and prayer throughout the week. All are welcome to celebrate the Eucharist with our
                parish family.
            </p>
            <div class="inline-flex items-center px-6 py-3 bg-white/20 rounded-full text-white">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Updated Weekly
            </div>
        </div>
    </section>

    <!-- Main Mass Schedule -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($groupedSchedules && count($groupedSchedules) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($groupedSchedules as $day => $schedules)
                        <div
                            class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
                                <h3 class="text-2xl font-bold text-white text-center">{{ $day }}</h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    @foreach ($schedules as $schedule)
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                            <div>
                                                <div class="text-lg font-semibold text-gray-900">
                                                    {{ $schedule->formatted_time }}
                                                </div>
                                                @if ($schedule->type !== 'Regular')
                                                    <div class="text-sm text-gray-600 mt-1">
                                                        {{ $schedule->type }} Mass
                                                    </div>
                                                @endif
                                            </div>
                                            @if ($schedule->type !== 'Regular')
                                                <span
                                                    class="bg-primary-100 text-primary-800 text-xs px-3 py-1 rounded-full font-medium">
                                                    {{ $schedule->type }}
                                                </span>
                                            @else
                                                <div class="w-3 h-3 bg-primary-500 rounded-full"></div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Mass Schedule Coming Soon</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">
                        We're updating our mass schedule. Please check back later or contact the parish office for
                        current times.
                    </p>
                    <a href="#contact"
                        class="inline-flex items-center px-6 py-3 text-lg font-semibold text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors duration-300">
                        Contact Parish Office
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Special Celebrations -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Special Celebrations</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Join us for special liturgical celebrations throughout the church year
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Christmas -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Christmas</h3>
                    <p class="text-gray-600 mb-6">Christmas Eve and Christmas Day masses celebrating the birth of Jesus
                        Christ.</p>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div>Dec 24: 6:00 PM, 10:00 PM</div>
                        <div>Dec 25: 6:00 AM, 8:00 AM, 10:00 AM</div>
                    </div>
                </div>

                <!-- Easter -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Easter</h3>
                    <p class="text-gray-600 mb-6">Easter Vigil and Easter Sunday masses celebrating the resurrection of
                        Jesus.</p>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div>Easter Vigil: 8:00 PM</div>
                        <div>Easter Sunday: 6:00 AM, 8:00 AM, 10:00 AM</div>
                    </div>
                </div>

                <!-- Ash Wednesday -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Ash Wednesday</h3>
                    <p class="text-gray-600 mb-6">Beginning of Lent with the distribution of ashes and call to
                        repentance.</p>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div>7:00 AM, 12:00 PM, 7:00 PM</div>
                        <div>Ashes distributed at all masses</div>
                    </div>
                </div>

                <!-- Palm Sunday -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Palm Sunday</h3>
                    <p class="text-gray-600 mb-6">Celebration of Jesus' triumphant entry into Jerusalem with blessing of
                        palms.</p>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div>Regular Sunday schedule</div>
                        <div>Palm blessing before each mass</div>
                    </div>
                </div>

                <!-- Good Friday -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-gray-700 to-gray-800 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Good Friday</h3>
                    <p class="text-gray-600 mb-6">Veneration of the Cross and commemoration of Jesus' passion and
                        death.</p>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div>Stations of the Cross: 3:00 PM</div>
                        <div>Veneration Service: 6:00 PM</div>
                    </div>
                </div>

                <!-- Pentecost -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-8 text-center hover:shadow-xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Pentecost</h3>
                    <p class="text-gray-600 mb-6">Celebrating the descent of the Holy Spirit upon the apostles.</p>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div>Regular Sunday schedule</div>
                        <div>Special prayers for gifts of the Spirit</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Information -->
    <section id="contact" class="py-12 sm:py-16 lg:py-20 bg-primary-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">Important Information</h2>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <svg class="w-6 h-6 text-primary-200 mt-1 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h3 class="text-xl font-semibold mb-2">Arrival Time</h3>
                                <p class="text-primary-100">Please arrive 15 minutes before mass begins to find seating
                                    and prepare for worship.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <svg class="w-6 h-6 text-primary-200 mt-1 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <div>
                                <h3 class="text-xl font-semibold mb-2">All Are Welcome</h3>
                                <p class="text-primary-100">Our parish welcomes everyone regardless of background.
                                    Visitors and newcomers are especially encouraged to join us.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <svg class="w-6 h-6 text-primary-200 mt-1 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <div>
                                <h3 class="text-xl font-semibold mb-2">Questions?</h3>
                                <p class="text-primary-100">Contact our parish office at
                                    {{ $churchInfo['phone'] ?? '+63 46 416 2345' }} for any questions about mass times
                                    or
                                    special celebrations.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Quick Contact</h3>
                    <div class="space-y-4 text-white">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary-200" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $churchInfo['phone'] ?? '+63 46 416 2345' }}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-primary-200" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $churchInfo['email'] ?? 'contact@saintpaulparish.ph' }}</span>
                        </div>
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-primary-200 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $churchInfo['address'] ?? 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
