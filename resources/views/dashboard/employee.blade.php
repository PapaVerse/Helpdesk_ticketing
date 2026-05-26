<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 font-sans" 
      x-data="{ loading: true, activeSlide: 1, slideCount: 3 }" 
      x-init="setTimeout(() => loading = false, 1200); setInterval(() => { activeSlide = activeSlide === slideCount ? 1 : activeSlide + 1 }, 10000)">

    <div x-show="loading" 
         x-transition:leave="transition ease-out duration-400"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-slate-900">
        <div class="w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin mb-4"></div>
        <h2 class="text-white text-sm font-bold tracking-wider uppercase animate-pulse">Loading Operations Portal...</h2>
    </div>

    <div x-show="!loading" 
         x-cloak
         x-transition:enter="transition ease-in duration-400"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="p-4 md:p-6">

        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 max-w-6xl mx-auto gap-4 bg-white border border-slate-200/80 p-4 rounded-2xl shadow-sm">
            <div class="text-center sm:text-left flex items-center gap-3">
                <div class="p-2.5 bg-blue-50 text-blue-700 rounded-xl hidden sm:block border border-blue-100/50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight uppercase">EMPLOYEE DASHBOARD</h1>
                    <p class="text-xs text-slate-500 font-medium">Welcome back, <strong class="text-blue-700">{{ Auth::user()->name }}</strong> — Terminal Connected</p>
                </div>
            </div>

            <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                <div class="relative" 
                     x-data="{ notificationCount: 0 }" 
                     x-init="
                        fetch('/notifications/count').then(r => r.json()).then(d => notificationCount = d.count);
                        setInterval(() => {
                            fetch('/notifications/count').then(r => r.json()).then(d => notificationCount = d.count)
                        }, 10000)
                     ">
                    
                    <button class="relative p-2.5 text-slate-500 hover:text-blue-600 hover:bg-slate-50 rounded-xl transition border border-transparent hover:border-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span x-show="notificationCount > 0" 
                              x-cloak
                              x-text="notificationCount"
                              class="absolute top-1.5 right-1.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full shadow-sm">
                        </span>
                    </button>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" 
                            class="flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl shadow-sm transition-all text-xs font-bold tracking-wider uppercase">
                        Options
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="open" 
                         x-cloak
                         class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-50 py-1 overflow-hidden" 
                         x-transition:enter="transition ease-out duration-150" 
                         x-transition:enter-start="transform opacity-0 scale-95" 
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95">
                    
                        <a href="/tickets/submitted" class="block px-4 py-2.5 text-xs font-semibold hover:bg-slate-50 text-slate-700 border-b border-slate-100 transition">View Ticket Catalog History</a>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-bold hover:bg-rose-50 text-rose-600 transition tracking-wide uppercase">
                                End Session
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            
            <div class="rounded-2xl shadow-sm border border-slate-200 bg-blue-600 text-white relative overflow-hidden flex flex-col h-full min-h-[420px] md:min-h-0">
                
                <div x-show="activeSlide === 1" 
                     x-cloak
                     x-transition:enter="transition transform ease-out duration-500"
                     x-transition:enter-start="translate-x-full opacity-0"
                     x-transition:enter-end="translate-x-0 opacity-100"
                     x-transition:leave="transition transform ease-in duration-400"
                     x-transition:leave-start="translate-x-0 opacity-100"
                     x-transition:leave-end="-translate-x-full opacity-0"
                     class="absolute inset-0 p-6 md:p-8 flex flex-col justify-between bg-gradient-to-br from-blue-600 to-indigo-700">
                    <div class="my-auto space-y-4">
                        <span class="inline-block px-2.5 py-1 bg-white/10 border border-white/20 rounded-lg text-[10px] font-bold uppercase tracking-widest">System Broadcast</span>
                        <h2 class="text-2xl md:text-3xl font-black tracking-tight leading-tight">Need Technical Assistance?</h2>
                        <p class="text-xs md:text-sm text-blue-100/90 leading-relaxed font-medium">
                            Have a hardware device discrepancy, software package layout failure, or pipeline network drop issue? We have you configured. Submit a support ticket log element index below, and our dispatch field engineers will respond promptly.
                        </p>
                    </div>
                    <div class="mt-4 flex gap-1.5 pt-4 border-t border-white/10">
                        <button @click="activeSlide = 1" class="w-10 h-1 bg-white rounded-full transition-all duration-300"></button>
                        <button @click="activeSlide = 2" class="w-10 h-1 bg-white/40 rounded-full hover:bg-white/60 transition-all duration-300"></button>
                        <button @click="activeSlide = 3" class="w-10 h-1 bg-white/40 rounded-full hover:bg-white/60 transition-all duration-300"></button>
                    </div>
                </div>

                <div x-show="activeSlide === 2" 
                     x-cloak
                     x-transition:enter="transition transform ease-out duration-500"
                     x-transition:enter-start="translate-x-full opacity-0"
                     x-transition:enter-end="translate-x-0 opacity-100"
                     x-transition:leave="transition transform ease-in duration-400"
                     x-transition:leave-start="translate-x-0 opacity-100"
                     x-transition:leave-end="-translate-x-full opacity-0"
                     class="absolute inset-0 p-6 md:p-8 flex flex-col justify-between bg-gradient-to-br from-emerald-600 to-teal-700">
                    <div class="my-auto space-y-4">
                        <span class="inline-block px-2.5 py-1 bg-white/10 border border-white/20 rounded-lg text-[10px] font-bold uppercase tracking-widest">Resource Knowledge Deck</span>
                        <h2 class="text-2xl md:text-3xl font-black tracking-tight leading-tight">Productivity Tools & Resources</h2>
                        <p class="text-xs md:text-sm text-emerald-100/90 leading-relaxed font-medium">
                            Access comprehensive alignment document maps, system operation tutorials, and utility guidelines. Keep enterprise engineering standards optimized by exploring the technical manual inventory archive library index.
                        </p>
                    </div>
                    <div class="mt-4 flex gap-1.5 pt-4 border-t border-white/10">
                        <button @click="activeSlide = 1" class="w-10 h-1 bg-white/40 rounded-full hover:bg-white/60 transition-all duration-300"></button>
                        <button @click="activeSlide = 2" class="w-10 h-1 bg-white rounded-full transition-all duration-300"></button>
                        <button @click="activeSlide = 3" class="w-10 h-1 bg-white/40 rounded-full hover:bg-white/60 transition-all duration-300"></button>
                    </div>
                </div>

                <div x-show="activeSlide === 3" 
                     x-cloak
                     x-transition:enter="transition transform ease-out duration-500"
                     x-transition:enter-start="translate-x-full opacity-0"
                     x-transition:enter-end="translate-x-0 opacity-100"
                     x-transition:leave="transition transform ease-in duration-400"
                     x-transition:leave-start="translate-x-0 opacity-100"
                     x-transition:leave-end="-translate-x-full opacity-0"
                     class="absolute inset-0 p-6 md:p-8 flex flex-col justify-between bg-gradient-to-br from-purple-600 to-indigo-800">
                    <div class="my-auto space-y-4">
                        <span class="inline-block px-2.5 py-1 bg-white/10 border border-white/20 rounded-lg text-[10px] font-bold uppercase tracking-widest">Security Framework Node</span>
                        <h2 class="text-2xl md:text-3xl font-black tracking-tight leading-tight">Account Security Parameters</h2>
                        <p class="text-xs md:text-sm text-purple-100/90 leading-relaxed font-medium">
                            Maintain profile database architecture security boundaries. Multi-factor profile authenticators must remain locked. Report suspicious configuration runtime logs directly to administrative officers. Always sign out.
                        </p>
                    </div>
                    <div class="mt-4 flex gap-1.5 pt-4 border-t border-white/10">
                        <button @click="activeSlide = 1" class="w-10 h-1 bg-white/40 rounded-full hover:bg-white/60 transition-all duration-300"></button>
                        <button @click="activeSlide = 2" class="w-10 h-1 bg-white/40 rounded-full hover:bg-white/60 transition-all duration-300"></button>
                        <button @click="activeSlide = 3" class="w-10 h-1 bg-white rounded-full transition-all duration-300"></button>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 md:p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col h-full justify-between">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-5">Submit Support Operations Ticket</h2>
                    
                    <form action="/tickets/store" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Subject Parameter</label>
                            <input type="text" name="subject" required 
                                   class="w-full text-xs md:text-sm bg-slate-50 border border-slate-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-inner" 
                                   placeholder="Enter detailed summary descriptive heading...">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Category Domain Classification</label>
                            <select name="category" 
                                    class="w-full text-xs md:text-sm bg-slate-50 border border-slate-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm font-medium text-slate-700">
                                <option value="hardware">Hardware / Device Cluster</option>
                                <option value="software">Software / Application Stack</option>
                                <option value="network">Internet / Network Infrastructure Route</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Diagnostic Log / Issue Description</label>
                            <textarea name="description" rows="4" required 
                                      class="w-full text-xs md:text-sm bg-slate-50 border border-slate-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-inner leading-relaxed" 
                                      placeholder="Provide breakdown context information parameters or operational failure criteria context logs details..."></textarea>
                        </div>
                        <button type="submit" 
                                class="w-full mt-2 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm">
                            Submit Operations Ticket
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
        
        <div class="max-w-6xl mx-auto mt-8">
            @include('components.footer')
        </div>
    </div>
</body>
</html>