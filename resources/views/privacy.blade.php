<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <main class="flex-grow p-4 md:p-8">
        <div class="max-w-4xl mx-auto bg-white p-6 md:p-10 rounded-2xl shadow-lg border border-gray-100">
            <h1 class="text-3xl font-bold text-blue-800 mb-2">Privacy Policy</h1>
            <p class="text-sm text-gray-400 mb-8">Last updated: May 25, 2026</p>
            
            <div class="space-y-6 text-gray-700 leading-relaxed">
                <section>
                    <h2 class="text-lg font-bold text-gray-900 mb-2">1. Data Collection</h2>
                    <p>We collect information provided by you when submitting support tickets, including your name, email, and technical descriptions of issues.</p>
                </section>
                
                <section>
                    <h2 class="text-lg font-bold text-gray-900 mb-2">2. Use of Information</h2>
                    <p>Your information is used solely to facilitate IT support, track ticket status, and provide communication between you and our technicians.</p>
                </section>
                
                <section>
                    <h2 class="text-lg font-bold text-gray-900 mb-2">3. Security</h2>
                    <p>We implement industry-standard security measures to ensure your data remains confidential and protected from unauthorized access.</p>
                </section>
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