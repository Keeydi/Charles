<x-layouts.app title="Forgot Password - Saint Paul Parish Church">
    <div class="flex items-center justify-center min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8">
            <div>
                <h1 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
                    Reset Your Password
                </h1>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Or
                    <a href="{{ route('parishioner.login') }}"
                        class="font-medium text-primary-600 hover:text-primary-500">
                        sign in to your account
                    </a>
                </p>
            </div>

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4">
                    <div class="text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4">
                    <div class="text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('parishioner.password.email') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">
                        Email address
                    </label>
                    <div class="mt-2">
                        <input id="email" name="email" type="email" required
                            class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:border-primary-600 focus:outline-none focus:ring-primary-600 sm:text-sm"
                            placeholder="Enter your email address" value="{{ old('email') }}">
                    </div>
                </div>

                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-primary-600 px-3 py-2 text-sm font-semibold leading-6 text-white hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                    Send Reset Link
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
