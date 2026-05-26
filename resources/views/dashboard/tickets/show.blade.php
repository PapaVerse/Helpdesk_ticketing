<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Ticket #{{ $ticket->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen text-gray-800 p-4 md:p-6">

    <div class="max-w-4xl mx-auto">
        
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4 bg-white border border-gray-200 p-4 rounded-2xl shadow-sm">
            <div class="text-center sm:text-left flex items-center gap-3">
                <div class="p-2 bg-slate-100 text-slate-700 rounded-xl hidden sm:block">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight uppercase">Ticket #{{ $ticket->id }}</h1>
                    <p class="text-xs text-gray-500 font-medium">Review details, view history, and update progress states.</p>
                </div>
            </div>
            <div class="w-full sm:w-auto">
                <a href="{{ route('admin.tickets.index') }}" 
                   class="w-full sm:w-auto inline-block text-center bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm">
                    Back to List
                </a>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm mb-6">
            <div class="mb-4">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-1">Subject</span>
                <h2 class="text-lg font-bold text-gray-900 tracking-tight">{{ $ticket->subject }}</h2>
            </div>
            
            <div class="mb-6">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-1">Description</span>
                <p class="text-xs text-gray-600 bg-gray-50 p-3.5 rounded-xl border border-gray-100 font-medium leading-relaxed">{{ $ticket->description }}</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-100 text-xs">
                <div>
                    <span class="font-bold text-gray-400 uppercase text-[10px] tracking-wider block mb-1">Status</span> 
                    @php
                        $statusColor = match($ticket->status) {
                            'Open' => 'bg-blue-50 text-blue-700 border-blue-200/50',
                            'In Progress' => 'bg-amber-50 text-amber-700 border-amber-200/50',
                            'Completed', 'Closed' => 'bg-emerald-50 text-emerald-700 border-emerald-200/50',
                            'Denied' => 'bg-rose-50 text-rose-700 border-rose-200/50',
                            default => 'bg-gray-50 text-gray-700 border-gray-200/50',
                        };
                    @endphp
                    <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $statusColor }}">
                        {{ $ticket->status }}
                    </span>
                </div>
                <div>
                    <span class="font-bold text-gray-400 uppercase text-[10px] tracking-wider block mb-1">Category</span> 
                    <span class="text-gray-900 font-bold bg-gray-100 px-2 py-0.5 rounded text-[11px] inline-block">{{ $ticket->category }}</span>
                </div>
                <div>
                    <span class="font-bold text-gray-400 uppercase text-[10px] tracking-wider block mb-1">Submitted By</span> 
                    <span class="text-gray-800 font-semibold">{{ $ticket->user->name ?? 'Unknown' }}</span>
                </div>
                <div>
                    <span class="font-bold text-gray-400 uppercase text-[10px] tracking-wider block mb-1">Created</span> 
                    <span class="text-gray-500 font-medium">{{ $ticket->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Conversation History</span>
                <span class="w-2 h-2 rounded-full bg-gray-300"></span>
            </div>
            
            <div class="space-y-3">
                @forelse($ticket->messages as $message)
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:border-gray-300 transition">
                        <div class="flex justify-between items-center border-b border-gray-50 pb-2 mb-2">
                            <span class="font-bold text-[11px] text-blue-600 uppercase tracking-wide">{{ $message->user->name }}</span>
                            <span class="text-[10px] text-gray-400 font-semibold uppercase">{{ $message->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-gray-700 font-medium leading-relaxed">{{ $message->content }}</p>
                    </div>
                @empty
                    <div class="bg-white p-6 rounded-xl border border-gray-200 text-center shadow-sm">
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">No updates recorded yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Update Status</h3>
            <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf 
                @method('PATCH')
                <div class="flex-grow">
                    <select name="status" class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 bg-white transition text-gray-700 font-semibold shadow-sm">
                        <option value="Open" {{ $ticket->status == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Pending" {{ $ticket->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Completed" {{ $ticket->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Closed" {{ $ticket->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                        <option value="Denied" {{ $ticket->status == 'Denied' ? 'selected' : '' }}>Denied</option>
                    </select>
                </div>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-6 rounded-xl text-[11px] tracking-wider uppercase transition shadow-md pt-3">
                    Update Status
                </button>
            </form>
        </div>
    </div>

</body>
</html>