<!DOCTYPE html>
<html>
<head>
    <title>Login & Password Recovery</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-xl shadow-md w-96 transition-all duration-300">

    @if (session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-2 rounded mb-4 text-sm text-center font-medium">
            {{ session('status') }}
        </div>
    @endif

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 p-4 mb-4 rounded text-sm">
        @foreach ($errors->all() as $error)
            <p class="text-center">{{ $error }}</p>
        @endforeach
    </div>
@endif

    <div id="login-form-box">
        <h2 class="text-2xl font-bold mb-1 text-center text-gray-800">Login</h2>
        <p class="text-xs text-gray-500 text-center mb-6">Helpdesk Ticket Management System</p>

        <form action="/login" method="POST">
            @csrf

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input name="email" type="email" value="{{ old('email') }}" required class="w-full p-2 border rounded text-black focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input name="password" type="password" required class="w-full p-2 border rounded text-black focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="text-right mb-4">
                <button type="button" onclick="showForm('forgot-box')" class="text-xs text-blue-600 hover:underline font-medium focus:outline-none">
                    Forgot Password?
                </button>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white p-2 rounded font-semibold transition shadow-sm">
                Login
            </button>
        </form>
    </div>

    <div id="forgot-box" class="hidden">
        <h2 class="text-xl font-bold mb-2 text-gray-800">Reset Password</h2>
        <p class="text-xs text-gray-500 mb-4">Enter your email address to receive a verification confirmation code.</p>

        <form action="/forgot-password/send-code" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Registered Email</label>
                <input name="email" type="email" placeholder="e.g., yourname@gmail.com" required class="w-full p-2 border rounded text-black focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center justify-between gap-2">
                <button type="button" onclick="showForm('login-form-box')" class="text-sm font-medium text-gray-600 hover:underline">
                    Back to Login
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold text-sm transition">
                    Send Code
                </button>
            </div>
        </form>
    </div>

    <div id="reset-verify-box" class="hidden">
        <h2 class="text-xl font-bold mb-2 text-gray-800">Verify Code</h2>
        <p class="text-xs text-gray-500 mb-4">Enter the code and specify your new secure profile access credentials.</p>

        <form action="/forgot-password/verify-and-update" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ session('reset_email') }}">

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Verification Code</label>
                <input name="code" type="text" maxlength="6" placeholder="Enter 6-digit code" required class="w-full p-2 border rounded text-black tracking-widest text-center font-bold text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input name="password" type="password" required class="w-full p-2 border rounded text-black focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center justify-between gap-2">
                <button type="button" onclick="showForm('forgot-box')" class="text-sm font-medium text-gray-600 hover:underline">
                    Resend Code
                </button>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold text-sm transition">
                    Update Password
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function showForm(targetId) {
        document.getElementById('login-form-box').classList.add('hidden');
        document.getElementById('forgot-box').classList.add('hidden');
        document.getElementById('reset-verify-box').classList.add('hidden');
        
        document.getElementById(targetId).classList.remove('hidden');
    }

    // Handle form steps redirection logic back from backend validation pipelines
    @if(session('step') === 'verify')
        showForm('reset-verify-box');
    @elseif($errors->has('forgot_email'))
        showForm('forgot-box');
    @endif
</script>

</body>
</html>