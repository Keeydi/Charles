<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <!-- Icon -->
            <div class="mb-6 flex justify-center">
                <div class="bg-yellow-100 rounded-full p-4">
                    <svg class="w-12 h-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Session Expired</h1>

            <!-- Message -->
            <p class="text-gray-600 mb-6">
                Your session has expired for security reasons. Please log in again to continue.
            </p>

            <!-- Details -->
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6 text-sm text-left">
                <p class="text-gray-700">
                    <strong>Why did this happen?</strong>
                </p>
                <ul class="mt-2 space-y-1 text-gray-600 list-disc list-inside">
                    <li>You have been inactive for more than 2 hours</li>
                    <li>You logged in from another device or browser</li>
                    <li>Your browser cookies were cleared</li>
                </ul>
            </div>

            <!-- Action Button -->
            <a href="{{ route('parishioner.login') }}"
                class="inline-block w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors duration-200">
                Go to Login Page
            </a>

            <!-- Secondary Link -->
            <a href="{{ route('home') }}"
                class="inline-block w-full mt-3 text-primary-600 hover:text-primary-700 font-semibold py-2 px-4">
                Return to Home
            </a>
        </div>

        <!-- Footer Info -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Need help? <a href="{{ route('contact') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Contact us</a></p>
        </div>
    </div>
</body>

</html>
