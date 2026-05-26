<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Helpdesk System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f0f4f8] min-h-screen flex flex-col font-sans antialiased">

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-2xl border border-gray-200/80 p-10 shadow-sm max-w-xl w-full text-center">
            
            <h1 class="text-3xl font-bold tracking-tight text-[#1e3a8a] mb-2">
                Welcome to Helpdesk System
            </h1>
            
            <p class="text-gray-500 text-base mb-8">
                Internal IT Support & Ticket Management System
            </p>
            
            <a href="/login"
               class="inline-block w-full sm:w-auto px-8 py-3 bg-[#2563eb] hover:bg-blue-700 text-white font-semibold rounded-xl tracking-wide shadow-md shadow-blue-600/10 active:scale-[0.99] transition-all duration-150">
                Access the System
            </a>

        </div>
    </main>

    <div class="text-gray-400">
        @include('components.footer')
    </div>

</body>
</html>