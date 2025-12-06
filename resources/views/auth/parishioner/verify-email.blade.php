<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-lg shadow-md">
            <!-- Header -->
            <div class="text-center">
                <div class="flex justify-center mb-4">
                    <div class="bg-blue-100 rounded-full p-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Verify Your Email</h2>
                <p class="text-gray-600 mb-2">
                    We sent a verification link to:
                </p>
                <p class="text-lg font-semibold text-gray-900 mb-6">
                    {{ auth('parishioner')->user()->email }}
                </p>
            </div>

            <!-- Status Messages -->
            @if ($message = Session::get('success'))
                <div class="rounded-md bg-green-50 p-4 border border-green-200">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-green-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <p class="ml-3 text-sm font-medium text-green-800">{{ $message }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 border border-red-200">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-red-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <div class="ml-3">
                            @foreach ($errors->all() as $error)
                                <p class="text-sm font-medium text-red-800">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-2">What to do next:</h3>
                <ol class="list-decimal list-inside text-sm text-blue-800 space-y-1">
                    <li>Check your email inbox</li>
                    <li>Click the "Verify Email Address" link</li>
                    <li>You'll be logged in and can access all features</li>
                </ol>
            </div>

            <!-- Didn't receive email section -->
            <div class="border-t pt-6">
                <p class="text-sm text-gray-600 text-center mb-4">
                    Didn't receive the verification email?
                </p>

                <form action="{{ route('parishioner.verification.send') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 transition-colors duration-200">
                        Resend Verification Email
                    </button>
                </form>
            </div>

            <!-- Help section -->
            <div class="border-t pt-6">
                <p class="text-xs text-gray-500 text-center">
                    The verification link will expire in 60 minutes. If you need help,
                    <a href="{{ route('contact') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                        contact us
                    </a>
                </p>
            </div>

            <!-- Logout option -->
            <div class="flex justify-center">
                <form method="POST" action="{{ route('parishioner.logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
