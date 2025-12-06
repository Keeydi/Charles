<x-layouts.app title="Home - Saint Paul Parish Church">
    <!-- Hero Section -->
    @php
        $bannerImage = \App\Helpers\SettingsHelper::get('general.banner_image');
    @endphp
    <section class="relative py-12 sm:py-16 lg:py-20 overflow-hidden {{ !$bannerImage ? 'bg-gradient-to-br from-primary-50 to-white' : '' }}"
        @if($bannerImage)
            style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ \Illuminate\Support\Facades\Storage::url($bannerImage) }}') center/cover no-repeat;"
        @endif>

        @if(!$bannerImage)
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="200" cy="200" r="150" stroke="currentColor" stroke-width="2" fill="none"
                        opacity="0.3" />
                    <circle cx="200" cy="200" r="100" stroke="currentColor" stroke-width="2" fill="none"
                        opacity="0.5" />
                    <circle cx="200" cy="200" r="50" stroke="currentColor" stroke-width="2" fill="none"
                        opacity="0.7" />
                </svg>
            </div>
        @endif

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold {{ $bannerImage ? 'text-white' : 'text-gray-900' }} mb-4 sm:mb-6">
                    Welcome Home
                </h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl {{ $bannerImage ? 'text-gray-100' : 'text-gray-600' }} mb-6 sm:mb-10 max-w-4xl mx-auto leading-relaxed px-2 sm:px-0">
                    {{ $churchInfo['name'] ?? 'Our Church' }} is more than a place of worship—
                    it's a home where faith, hope, and love flourish in a vibrant community dedicated to serving God and
                    one another.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @guest('parishioner')
                        <a href="{{ route('parishioner.register') }}"
                            class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-primary-600 rounded-lg hover:bg-primary-700 transform hover:scale-105 transition-all duration-300 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Become a Member
                        </a>
                    @endguest
                    <a href="#about"
                        class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold {{ $bannerImage ? 'text-white border-2 border-white hover:bg-white hover:text-primary-600' : 'text-primary-600 border-2 border-primary-600 hover:bg-primary-600 hover:text-white' }} rounded-lg transition-all duration-300">
                        Learn More About Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Priest & Leadership Section -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Our Leadership</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Meet the dedicated spiritual leaders who guide our parish community
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                <!-- Parish Priest -->
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div
                            class="w-48 h-48 mx-auto rounded-full overflow-hidden border-4 border-primary-200 group-hover:border-primary-400 transition-colors duration-300">
                            <img src="/images/priest-placeholder.jpg" alt="Parish Priest"
                                class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2">
                            <div
                                class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">
                        {{ $churchInfo['priest_name'] ?? 'Fr. Juan dela Cruz' }}
                    </h3>
                    <p class="text-primary-600 font-semibold mb-4">Parish Priest</p>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $churchInfo['priest_bio'] ?? 'Our dedicated parish priest, serving our community with love, wisdom, and unwavering devotion to God\'s calling.' }}
                    </p>
                </div>

                <!-- Associate Pastor -->
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div
                            class="w-48 h-48 mx-auto rounded-full overflow-hidden border-4 border-gray-200 group-hover:border-gray-400 transition-colors duration-300">
                            <img src="/images/priest-placeholder.jpg" alt="Associate Pastor"
                                class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Fr. Miguel Santos</h3>
                    <p class="text-gray-600 font-semibold mb-4">Associate Pastor</p>
                    <p class="text-gray-600 leading-relaxed">
                        Focused on youth ministry and community outreach, Fr. Miguel brings energy and passion to our
                        parish's mission.
                    </p>
                </div>

                <!-- Deacon -->
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div
                            class="w-48 h-48 mx-auto rounded-full overflow-hidden border-4 border-gray-200 group-hover:border-gray-400 transition-colors duration-300">
                            <img src="/images/priest-placeholder.jpg" alt="Deacon" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Deacon Roberto Cruz</h3>
                    <p class="text-gray-600 font-semibold mb-4">Permanent Deacon</p>
                    <p class="text-gray-600 leading-relaxed">
                        Dedicated to service and social ministry, Deacon Roberto assists in liturgical celebrations and
                        community care.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">About Our Parish</h2>
                    <div class="space-y-6 text-lg text-gray-600 leading-relaxed">
                        @if ($churchInfo && isset($churchInfo['about_us']))
                            <p>{{ $churchInfo['about_us'] }}</p>
                        @else
                            <p>
                                Founded in 1985, $churchInfo has been a beacon of faith and community
                                in Dasmariñas, Cavite. We are a vibrant Catholic community committed to spreading God's
                                love
                                through worship, fellowship, and service.
                            </p>
                            <p>
                                Our parish family welcomes people from all walks of life, creating a warm and inclusive
                                environment where everyone can grow in their relationship with God and one another.
                            </p>
                        @endif
                    </div>
                    <div class="mt-8 grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary-600 mb-2">1985</div>
                            <div class="text-gray-600">Founded</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary-600 mb-2">1200+</div>
                            <div class="text-gray-600">Members</div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="aspect-square rounded-2xl overflow-hidden shadow-2xl">
                        @if($bannerImage)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($bannerImage) }}" alt="Church Interior"
                                class="w-full h-full object-cover">
                        @else
                            <img src="/images/church-placeholder.jpg" alt="Church Interior"
                                class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div
                        class="absolute -bottom-6 -right-6 w-32 h-32 bg-primary-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-16 h-16 text-primary-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ministries & Organizations -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Parish Ministries</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Discover opportunities to serve and grow in faith through our various ministries and organizations
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Liturgical Ministry -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Liturgical Ministry</h3>
                    <p class="text-gray-600">Lectors, Eucharistic Ministers, Altar Servers, and Choir members</p>
                </div>

                <!-- Youth Ministry -->
                {{-- <div class="text-center group">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Youth Ministry</h3>
                    <p class="text-gray-600">Engaging young people in faith formation and community service</p>
                </div> --}}

                <!-- Social Action -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Social Action</h3>
                    <p class="text-gray-600">Outreach programs, feeding ministries, and community support</p>
                </div>

                <!-- Family Life -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Family Life</h3>
                    <p class="text-gray-600">Marriage enrichment, family counseling, and parenting support</p>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#"
                    class="inline-flex items-center px-6 py-3 text-lg font-semibold text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors duration-300">
                    Explore All Ministries
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Location & Contact Info -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-primary-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Visit Us</h2>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Address</h3>
                                <p class="text-gray-600">
                                    {{ $churchInfo['address'] ?? 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Phone</h3>
                                <p class="text-gray-600">{{ $churchInfo['phone'] ?? '+63 46 416 2345' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div
                                class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Email</h3>
                                <p class="text-gray-600">
                                    {{ $churchInfo['email'] ?? 'contact@saintpaulparish.ph' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden shadow-xl">
                        <!-- Placeholder for Google Maps or church image -->
                        <div
                            class="w-full h-full bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                            <div class="text-center">
                                <svg class="w-24 h-24 text-primary-600 mx-auto mb-4" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-primary-700 font-semibold">Interactive Map Coming Soon</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
