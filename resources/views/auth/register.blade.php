<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - My Flight Logbook</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-black font-sans" style="font-family: Helvetica, sans-serif;">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl shadow-lg p-8 space-y-6">
        
        <h1 class="text-3xl font-bold text-center">Create an Account</h1>
        <p class="text-center text-gray-600">Join to track your flights with ease</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3">
                @foreach ($errors->all() as $error)
                    <p class="text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.perform') }}" class="space-y-5">
            @csrf
            <input name="name" type="text" placeholder="Full Name" value="{{ old('name') }}" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#be3939] focus:outline-none">

            <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#be3939] focus:outline-none">

            <input name="password" type="password" placeholder="Password" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#be3939] focus:outline-none">

            <input name="password_confirmation" type="password" placeholder="Confirm Password" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#be3939] focus:outline-none">
            
            <button type="submit"
                class="w-full bg-gradient-to-r from-[#be3939] to-[#c684c6] text-white font-semibold py-2 rounded-lg shadow hover:opacity-90 transition">
                Register
            </button>
        </form>

        <p class="text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#be3939] hover:underline">Login</a>
        </p>
    </div>
</div>

</body>
</html>
