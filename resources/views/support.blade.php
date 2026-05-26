<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <main class="flex-grow p-4 md:p-8">
        <div class="max-w-4xl mx-auto bg-white p-6 md:p-10 rounded-2xl shadow-lg border border-gray-100">
            <h1 class="text-3xl font-bold text-blue-800 mb-2">Support</h1>
            <p class="text-gray-600 mb-8">We are here to help you resolve any issues.</p>
            
            <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 mb-8">
                <h2 class="text-lg font-bold text-blue-900 mb-2">Need immediate assistance?</h2>
                <p class="text-blue-700">Our team at <span class="font-semibold">Liknayan Tech Solutions</span> is ready to assist you via the following channels:</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mb-10">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Email</p>
                    <p class="text-gray-800 font-medium">support@liknayantech.com</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Phone</p>
                    <p class="text-gray-800 font-medium">(046) 555-0123</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Office Hours</p>
                    <p class="text-gray-800 font-medium">Mon - Fri, 8 AM - 5 PM</p>
                </div>
            </div>

            <div class="border-t pt-8">
                <h3 class="font-bold text-gray-800 mb-2">Frequently Asked Questions</h3>
                <p class="text-gray-600">Please check your existing tickets in the dashboard for the most recent updates before reaching out via email.</p>
            </div>

        <div class="mt-10 flex justify-center">
            <a href="{{ url()->previous() }}" class="flex items-center justify-center w-12 h-12 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full transition-all duration-200 shadow-sm" title="Go Back">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
        </div>
        </div>
    </main>

    @include('components.footer')
</body>
</html>