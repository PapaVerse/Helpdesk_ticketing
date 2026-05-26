<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Tickets</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <div class="max-w-7xl mx-auto py-8 px-6">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">All Support Tickets</h2>
                <p class="text-gray-500 text-sm mt-0.5">Filter, trace, and manage system tickets.</p>
            </div>
            <a href="{{ route('dashboard.admin') }}" 
               class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-600 rounded-lg shadow-sm hover:bg-gray-50 hover:border-gray-400 hover:text-gray-800 transition-all duration-200 text-sm font-medium">
                Back
            </a>
        </div>

        <form method="GET" action="{{ url()->current() }}" class="mb-6 bg-white p-5 rounded-xl border border-gray-200 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">Search Keywords</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Subject or user name..." class="w-full border border-gray-300 p-2 text-sm rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">Ticket Status</label>
                <select name="status" class="w-full border border-gray-300 p-2 text-sm rounded-lg shadow-sm bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="">All Statuses</option>
                    <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">Category</label>
                <select name="category" class="w-full border border-gray-300 p-2 text-sm rounded-lg shadow-sm bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="">All Categories</option>
                    <option value="hardware" {{ request('category') == 'hardware' ? 'selected' : '' }}>Hardware</option>
                    <option value="software" {{ request('category') == 'software' ? 'selected' : '' }}>Software</option>
                    <option value="network" {{ request('category') == 'network' ? 'selected' : '' }}>Network</option>
                </select>
            </div>

            <div class="flex items-center gap-3 w-full">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm flex-1 h-[38px]">
                    Filter
                </button>
                <a href="{{ url()->current() }}" class="text-center border border-gray-300 text-gray-600 px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-50 hover:text-gray-800 transition shadow-sm flex-1 h-[38px] flex items-center justify-center">
                    Reset
                </a>
            </div>

            <div class="lg:col-span-4 flex justify-end gap-3 mt-1 border-t pt-3 border-gray-100">
                <a href="{{ url()->current() . '/export?type=csv&' . http_build_query(request()->all()) }}" title="Export CSV Data" class="text-green-600 hover:text-green-800 transition">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                </a>
                <a href="{{ url()->current() . '/export?type=pdf&' . http_build_query(request()->all()) }}" title="Export PDF Data" class="text-red-600 hover:text-red-800 transition">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </a>
            </div>
        </form>
        
        <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Subject</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs font-semibold text-gray-500">#{{ $ticket->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $ticket->user->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 max-w-xs truncate" title="{{ $ticket->subject }}">{{ $ticket->subject }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = match($ticket->status) {
                                    'Open' => 'bg-green-50 text-green-700 border-green-200',
                                    'Pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                    'Resolved' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Closed' => 'bg-gray-100 text-gray-600 border-gray-300',
                                    default => 'bg-gray-50 text-gray-700 border-gray-200',
                                };
                            @endphp
                            <span class="px-2.5 py-1 text-xs font-bold uppercase tracking-wider rounded-md border {{ $statusColor }}">
                                {{ $ticket->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold inline-flex items-center gap-1 group">
                                View Details 
                                <span class="transform group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 font-medium">
                            No service tickets found matching your active filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if($tickets->hasPages())
            <div class="p-4 border-t border-gray-200 bg-gray-50/50">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>