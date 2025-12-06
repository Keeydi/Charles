@php
    use App\Helpers\SettingsHelper;
@endphp

<x-layouts.app title="About Us - Saint Paul Parish Church">
    <!-- Hero Section -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                {{ SettingsHelper::get('about.hero_title', 'About Our Parish') }}
            </h1>
            <p class="text-xl md:text-2xl text-primary-100 mb-8 max-w-4xl mx-auto">
                {{ SettingsHelper::get('about.hero_subtitle', 'Discover our history, mission, and the vibrant faith community that makes Saint Paul Parish Church a spiritual home for all.') }}
            </p>
            <div class="inline-flex items-center px-6 py-3 bg-white/20 rounded-full text-white">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                Serving since {{ SettingsHelper::get('about.founded_year', '1985') }}
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8">
                        {{ SettingsHelper::get('about.story_title', 'Our Story') }}
                    </h2>
                    <div class="space-y-6 text-lg text-gray-600 leading-relaxed">
                        <p>
                            {!! SettingsHelper::get(
                                'about.story_content',
                                'Saint Paul Parish Church was established in 1985 with a simple yet profound mission: to create a welcoming community where faith, hope, and love flourish. What began as a small gathering of faithful families has grown into a vibrant parish serving over 1,200 members.',
                            ) !!}
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary-600 mb-2">
                                {{ SettingsHelper::get('about.founded_year', '1985') }}
                            </div>
                            <div class="text-gray-600">Founded</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary-600 mb-2">
                                {{ SettingsHelper::get('about.years_of_service', '35') }}+
                            </div>
                            <div class="text-gray-600">Years</div>
                        </div>
                    </div>
                </div>

                <!-- Church Images -->
                <div class="space-y-6">
                    @if (SettingsHelper::get('about.story_image_1'))
                        <div class="relative">
                            <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl">
                                <img src="{{ Storage::url(SettingsHelper::get('about.story_image_1')) }}"
                                    alt="Church Story Image" class="w-full h-full object-cover">
                            </div>
                            <div
                                class="absolute -bottom-6 -right-6 w-40 h-40 bg-primary-100 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-primary-600 mx-auto mb-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <div class="text-sm font-semibold text-primary-700">Est.
                                        {{ SettingsHelper::get('about.founded_year', '1985') }}</div>
                                </div>
                            </div>
                        </div>
                    @endif


                    @if (!SettingsHelper::get('about.story_image_1'))
                        <div class="relative">
                            <div
                                class="aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-24 h-24 text-primary-600 mx-auto mb-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <h3 class="text-xl font-semibold text-primary-700 mb-2">Church Gallery</h3>
                                    <p class="text-primary-600">Historical photos coming soon</p>
                                </div>
                            </div>
                            <div
                                class="absolute -bottom-6 -right-6 w-40 h-40 bg-primary-100 rounded-2xl flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-primary-600 mx-auto mb-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <div class="text-sm font-semibold text-primary-700">Est.
                                        {{ SettingsHelper::get('about.founded_year', '1985') }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Our Mission & Vision</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Guided by faith and inspired by service, we strive to build a community rooted in God's love
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Mission -->
                <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-6">
                        {{ SettingsHelper::get('about.mission_title', 'Our Mission') }}
                    </h3>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        {!! SettingsHelper::get(
                            'about.mission_content',
                            'To proclaim the Gospel of Jesus Christ through worship, education, and service, fostering a community where all people can experience God\'s love, grow in faith, and serve others with compassion and justice.',
                        ) !!}
                    </p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-primary-500 rounded-full"></div>
                            <span class="text-gray-700">Proclaim the Gospel through word and deed</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-primary-500 rounded-full"></div>
                            <span class="text-gray-700">Foster spiritual growth and formation</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-primary-500 rounded-full"></div>
                            <span class="text-gray-700">Serve the community with love and compassion</span>
                        </div>
                    </div>
                </div>

                <!-- Vision -->
                <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-shadow duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-6">
                        {{ SettingsHelper::get('about.vision_title', 'Our Vision') }}
                    </h3>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        {!! SettingsHelper::get(
                            'about.vision_content',
                            'To be a beacon of hope and transformation in our community, where every person experiences the joy of belonging to God\'s family and is empowered to live out their faith through acts of love and service.',
                        ) !!}
                    </p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <span class="text-gray-700">Be a beacon of hope in our community</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <span class="text-gray-700">Create a sense of belonging for all</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            <span class="text-gray-700">Empower faithful service and witness</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Our Core Values</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    These fundamental principles guide our actions and shape our community life
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Faith -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Faith</h3>
                    <p class="text-gray-600">
                        Deepening our relationship with God through prayer, worship, and Scripture study.
                    </p>
                </div>

                <!-- Hope -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Hope</h3>
                    <p class="text-gray-600">
                        Living with confidence in God's promises and sharing that hope with others.
                    </p>
                </div>

                <!-- Love -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Love</h3>
                    <p class="text-gray-600">
                        Expressing God's love through our relationships and service to one another.
                    </p>
                </div>

                <!-- Service -->
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Service</h3>
                    <p class="text-gray-600">
                        Following Christ's example by serving others, especially those in need.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Parish Leadership -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    {{ SettingsHelper::get('about.priests_title', 'Our Priests') }}
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    {{ SettingsHelper::get('about.priests_subtitle', 'Dedicated servants called to guide and support our parish community') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                @php
                    // Get all priest-related settings with flattened keys
                    $allSettings = collect();
                    $index = 0;
                    $priests = [];

                    // Loop through potential priest indices to build array
                    while (true) {
                        $name = SettingsHelper::get("about.priests.{$index}.name", null);
                        if (empty($name)) {
                            break; // No more priests
                        }

                        $priests[] = [
                            'name' => $name,
                            'title' => SettingsHelper::get("about.priests.{$index}.title", 'Priest'),
                            'image' => SettingsHelper::get("about.priests.{$index}.image", null),
                            'bio' => SettingsHelper::get("about.priests.{$index}.bio", ''),
                        ];

                        $index++;
                    }
                @endphp

                @if (count($priests) > 0)
                    @foreach ($priests as $priest)
                        @if (!empty($priest['name']))
                            <div class="group">
                                <div
                                    class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                                    <!-- Priest Image with Enhanced Design -->
                                    <div class="relative mb-8">
                                        <div
                                            class="w-40 h-40 mx-auto rounded-full overflow-hidden border-4 border-primary-500 shadow-xl group-hover:scale-105 transition-transform duration-300 relative">
                                            <!-- Gradient border effect -->
                                            <div
                                                class="absolute -inset-1 bg-gradient-to-r from-primary-400 to-primary-600 rounded-full opacity-75 group-hover:opacity-100 transition-opacity duration-300">
                                            </div>
                                            <div class="relative w-full h-full rounded-full overflow-hidden bg-white">
                                                @if (!empty($priest['image']))
                                                    <img src="{{ Storage::url($priest['image']) }}"
                                                        alt="{{ $priest['name'] }}"
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <div
                                                        class="w-full h-full bg-gradient-to-br from-primary-100 via-primary-200 to-primary-300 flex items-center justify-center">
                                                        <svg class="w-20 h-20 text-primary-600" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5"
                                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Role Badge -->
                                        <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2">
                                            <div
                                                class="px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full shadow-lg border-4 border-white">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    @if (str_contains(strtolower($priest['title'] ?? ''), 'parish priest'))
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                    @elseif(str_contains(strtolower($priest['title'] ?? ''), 'associate'))
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    @else
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    @endif
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Priest Information -->
                                    <div class="text-center space-y-4">
                                        <!-- Name with Styling -->
                                        <div>
                                            <h3
                                                class="text-2xl font-bold text-gray-900 mb-1 group-hover:text-primary-600 transition-colors duration-300">
                                                {{ $priest['name'] }}
                                            </h3>
                                            <div
                                                class="w-16 h-0.5 bg-gradient-to-r from-primary-400 to-primary-600 mx-auto mb-3">
                                            </div>
                                        </div>

                                        <!-- Title/Position -->
                                        <div
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-primary-50 text-primary-700 border border-primary-200">
                                            {{ $priest['title'] ?? 'Priest' }}
                                        </div>

                                        <!-- Biography -->
                                        @if (!empty($priest['bio']))
                                            <div class="mt-6 p-4 bg-gray-50 rounded-xl border-l-4 border-primary-500">
                                                <p class="text-gray-700 leading-relaxed text-sm italic">
                                                    "{{ $priest['bio'] }}"
                                                </p>
                                            </div>
                                        @endif

                                        <!-- Decorative Element -->
                                        <div class="flex justify-center items-center space-x-2 mt-6 opacity-60">
                                            <div class="w-2 h-2 bg-primary-300 rounded-full"></div>
                                            <div class="w-1 h-1 bg-primary-400 rounded-full"></div>
                                            <div class="w-2 h-2 bg-primary-300 rounded-full"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <!-- Fallback content with enhanced design -->
                    <div class="group">
                        <div
                            class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                            <!-- Priest Image with Enhanced Design -->
                            <div class="relative mb-8">
                                <div
                                    class="w-40 h-40 mx-auto rounded-full overflow-hidden border-4 border-primary-500 shadow-xl group-hover:scale-105 transition-transform duration-300 relative">
                                    <!-- Gradient border effect -->
                                    <div
                                        class="absolute -inset-1 bg-gradient-to-r from-primary-400 to-primary-600 rounded-full opacity-75 group-hover:opacity-100 transition-opacity duration-300">
                                    </div>
                                    <div class="relative w-full h-full rounded-full overflow-hidden bg-white">
                                        <div
                                            class="w-full h-full bg-gradient-to-br from-primary-100 via-primary-200 to-primary-300 flex items-center justify-center">
                                            <svg class="w-20 h-20 text-primary-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Role Badge -->
                                <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2">
                                    <div
                                        class="px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full shadow-lg border-4 border-white">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Priest Information -->
                            <div class="text-center space-y-4">
                                <!-- Name with Styling -->
                                <div>
                                    <h3
                                        class="text-2xl font-bold text-gray-900 mb-1 group-hover:text-primary-600 transition-colors duration-300">
                                        Fr. Juan dela Cruz
                                    </h3>
                                    <div
                                        class="w-16 h-0.5 bg-gradient-to-r from-primary-400 to-primary-600 mx-auto mb-3">
                                    </div>
                                </div>

                                <!-- Title/Position -->
                                <div
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-primary-50 text-primary-700 border border-primary-200">
                                    Parish Priest
                                </div>

                                <!-- Biography -->
                                <div class="mt-6 p-4 bg-gray-50 rounded-xl border-l-4 border-primary-500">
                                    <p class="text-gray-700 leading-relaxed text-sm italic">
                                        "Leading our parish with wisdom, compassion, and devotion to God's calling for
                                        over 15 years."
                                    </p>
                                </div>

                                <!-- Decorative Element -->
                                <div class="flex justify-center items-center space-x-2 mt-6 opacity-60">
                                    <div class="w-2 h-2 bg-primary-300 rounded-full"></div>
                                    <div class="w-1 h-1 bg-primary-400 rounded-full"></div>
                                    <div class="w-2 h-2 bg-primary-300 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Patron Saint Section -->
    <section class="py-12 sm:py-16 lg:py-20 bg-primary-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="text-white">
                    <h2 class="text-4xl md:text-5xl font-bold mb-8">Saint Paul the Apostle</h2>
                    <div class="space-y-6 text-lg text-primary-100 leading-relaxed">
                        <p>
                             Our parish is dedicated to <strong>Saint Paul the Apostle</strong>, a tireless missionary and faithful servant of
                             Christ whose writings and journeys helped spread the Gospel to the world. Once known as Saul of Tarsus, his dramatic
                                conversion on the road to Damascus reminds us of the power of God's grace to transform hearts and lives.
                            </p>
                            <p>
                            Saint Paul’s zeal for proclaiming Christ, his deep faith amid suffering, and his letters that continue to guide the
                             Church today inspire our parish community to live out our faith with courage and conviction. His words,
                             <em>“I can do all things through Christ who strengthens me”</em> (Philippians 4:13), remind us to trust in God’s
                             strength in every challenge.
                            </p>
                            <p>
                             As a parish family, we strive to follow Saint Paul’s example of faith, service, and evangelization — bringing the
                             message of Christ’s love to others through our words and actions.
                            </p>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-2xl font-bold text-white mb-4">Feast Day Celebration</h3>
                        <p class="text-primary-100">
                            We joyfully celebrate the <strong>Feast of the Conversion of Saint Paul the Apostle</strong> every <strong>January 25th</strong>.
                            This special day commemorates Saint Paul’s dramatic encounter with Christ on the road to Damascus — a moment that transformed him
                            from a persecutor of Christians into one of the Church’s greatest missionaries. Our parish marks this feast with solemn Masses,
                            processions, and community celebrations that renew our faith and inspire us to continue Saint Paul’s mission of spreading the Gospel
                            with zeal and courage.
                        </p>
                    </div>
                </div>

                <div class="relative">
                    <div class="aspect-[3/4] bg-white/10 backdrop-blur-sm rounded-2xl shadow-2xl overflow-hidden">
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="w-full h-full">
                                <img src="{{ asset('gallery/Saintpaul.jpg') }}" 
                                     alt="Saint Paul the Apostle" 
                                     class="w-full h-full object-cover rounded-2xl">
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute -top-6 -left-6 w-24 h-24 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Join Our Parish Family</h2>
            <p class="text-xl text-primary-100 mb-10 leading-relaxed">
                Whether you're new to the area or seeking a spiritual home, we invite you to become part of our loving
                community.
                Experience the joy of belonging and growing in faith together.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @guest('parishioner')
                    <a href="{{ route('parishioner.register') }}"
                        class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-primary-600 bg-white rounded-lg hover:bg-gray-100 transform hover:scale-105 transition-all duration-300 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Become a Member
                    </a>
                @endguest
                <a href="/contact"
                    class="inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white border-2 border-white rounded-lg hover:bg-white hover:text-primary-600 transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    Get in Touch
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
