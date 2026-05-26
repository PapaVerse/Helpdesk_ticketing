<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen text-gray-800" 
      x-data="{ loading: true }" 
      x-init="setTimeout(() => loading = false, 1200)">

    <div x-show="loading" 
         x-transition:leave="transition ease-out duration-400"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-slate-900">
        <div class="w-12 h-12 border-4 border-emerald-500 border-t-transparent rounded-full animate-spin mb-4"></div>
        <h2 class="text-white text-sm font-bold tracking-wider uppercase animate-pulse">Loading Admin Portal...</h2>
    </div>

    <div x-show="!loading" 
         x-transition:enter="transition ease-in duration-400"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="p-4 md:p-6"
         style="display: none;">

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 max-w-7xl mx-auto gap-4 bg-white border border-gray-200 p-4 rounded-2xl shadow-sm">
            <div class="text-center md:text-left flex items-center gap-3">
                <div class="p-2 bg-emerald-50 text-emerald-700 rounded-xl hidden sm:block">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight uppercase">ADMIN DASHBOARD</h1>
                    <p class="text-xs text-gray-500 font-medium">Welcome back, <strong class="text-emerald-700">{{ Auth::user()->name }}</strong> — System Console Monitoring Active</p>
                </div>
            </div>

            <div class="relative group w-full md:w-auto">
                <button class="w-full md:w-auto flex items-center justify-between space-x-2 bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm">
                    <span class="font-bold">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden">
                    <div class="px-4 py-2 text-[10px] text-gray-400 uppercase font-bold tracking-wider bg-gray-50/50 border-b border-gray-100">Account Management</div>
                    <a href="/profile" class="block px-4 py-2.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">Profile Settings</a>
                    <div class="border-t border-gray-100"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2.5 text-xs text-red-600 hover:bg-red-50 transition font-bold tracking-wider uppercase">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto mb-6 grid grid-cols-2 md:grid-cols-6 gap-3">
            @foreach(['Open' => 'blue', 'In Progress' => 'amber', 'Pending' => 'violet', 'Completed' => 'emerald', 'Closed' => 'slate', 'Denied' => 'rose'] as $label => $color)
                <div class="bg-white p-3.5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">{{ $label }}</span>
                        <div class="text-2xl font-black text-gray-900 mt-0.5">{{ $statusCounts[$label] ?? 0 }}</div>
                    </div>
                    <div class="w-2.5 h-2.5 rounded-full bg-{{ $color }}-500 shadow-sm animate-pulse"></div>
                </div>
            @endforeach
        </div>

        <div class="max-w-7xl mx-auto mb-6 bg-white p-5 rounded-xl shadow-sm border border-gray-200">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Systems Category Distribution Parameters</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($categoryData as $category => $data)
                <div class="bg-gray-50/50 p-3 rounded-lg border border-gray-100">
                    <div class="flex justify-between text-xs mb-1.5 font-semibold">
                        <span class="text-gray-700 capitalize">{{ $category }}</span>
                        <span class="text-blue-600">{{ $data['percent'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200/70 rounded-full h-2 shadow-inner">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-2 rounded-full transition-all duration-500" 
                             style="width: {{ $data['percent'] }}%">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="max-w-7xl mx-auto bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 md:p-5 border-b border-gray-200 flex justify-between items-center bg-gray-50/50">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">Recent Incident Logs Feed Deck</h2>
                <a href="{{ route('admin.tickets.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold tracking-wider uppercase transition shadow-sm">View All Instances</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50 text-gray-400 uppercase text-[10px] font-bold tracking-wider">
                            <th class="px-6 py-3.5">ID Node</th>
                            <th class="px-6 py-3.5">User Identity</th>
                            <th class="px-6 py-3.5">Subject Head</th>
                            <th class="px-6 py-3.5">Category Scope</th>
                            <th class="px-6 py-3.5">Status Phase</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700 bg-white">
                        @foreach($tickets as $ticket)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-bold text-gray-400">#{{ $ticket->id }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $ticket->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 truncate max-w-xs text-gray-600 font-medium">{{ $ticket->subject }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-600 font-bold text-[10px] rounded uppercase tracking-wider">
                                    {{ $ticket->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider shrink-0 {{ $ticket->status == 'Open' ? 'bg-blue-50 text-blue-600' : ($ticket->status == 'In Progress' ? 'bg-amber-50 text-amber-700' : ($ticket->status == 'Pending' ? 'bg-violet-50 text-violet-600' : ($ticket->status == 'Completed' ? 'bg-emerald-50 text-emerald-600' : ($ticket->status == 'Closed' ? 'bg-slate-100 text-slate-600' : 'bg-red-50 text-red-600')))) }}">
                                    {{ $ticket->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="inline-block bg-white hover:bg-gray-50 border border-gray-200 text-slate-800 font-bold px-2.5 py-1 rounded-lg text-[10px] uppercase tracking-wider transition shadow-sm">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50/50 px-6 py-4 border-t border-gray-200 flex justify-between items-center text-[10px] text-gray-400 uppercase font-bold tracking-wider">
                <span>Showing {{ count($tickets) }} of {{ $totalTicketsCount }} total tickets</span>
            </div>
        </div>

        <div class="max-w-7xl mx-auto mt-6">
            @include('components.footer')
        </div>
    </div>

</body>
</html>