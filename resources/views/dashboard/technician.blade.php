<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Dashboard</title>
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
        <h2 class="text-white text-sm font-bold tracking-wider uppercase animate-pulse">Loading Operations Portal...</h2>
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight uppercase">TECHNICIAN DASHBOARD</h1>
                    <p class="text-xs text-gray-500 font-medium">Welcome back, <strong class="text-emerald-700">{{ Auth::user()->name }}</strong> — System Console Monitoring Active</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="w-full md:w-auto bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm">Logout</button>
            </form>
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

        <div class="max-w-7xl mx-auto min-h-[700px] md:h-[82vh] bg-white rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row overflow-hidden" 
             x-data="{ 
                selectedTicket: null,
                scrollChatBottom() {
                    this.$nextTick(() => {
                        const el = document.getElementById('tech-chat-box');
                        if (el) el.scrollTop = el.scrollHeight;
                    });
                }
             }">
            
            <div class="w-full md:w-1/4 border-b md:border-b-0 md:border-r border-gray-200 flex flex-col h-[280px] md:h-full shrink-0">
                <div class="p-4 bg-gray-50/70 border-b font-bold text-sm text-gray-700 tracking-wider uppercase">Assigned Tasks Feed</div>

                <div class="flex-1 overflow-y-auto divide-y divide-gray-100">
                    @foreach($tickets as $ticket)
                    <button @click="selectedTicket = {{ json_encode($ticket->load('messages.user')) }}; scrollChatBottom();"
                            :class="selectedTicket && selectedTicket.id === {{ $ticket->id }} ? 'bg-blue-50/70 border-emerald-600' : 'border-transparent hover:bg-slate-50/80'"
                            class="w-full text-left p-4 border-l-4 transition flex flex-col gap-1 relative">
                        
                        <div class="flex justify-between items-start gap-2 w-full">
                            <h4 class="font-semibold text-gray-900 text-sm line-clamp-1 pr-1">{{ $ticket->subject }}</h4>
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider shrink-0 {{ $ticket->status == 'Open' ? 'bg-blue-50 text-blue-600' : ($ticket->status == 'In Progress' ? 'bg-amber-50 text-amber-700' : ($ticket->status == 'Pending' ? 'bg-violet-50 text-violet-600' : ($ticket->status == 'Completed' ? 'bg-emerald-50 text-emerald-600' : ($ticket->status == 'Closed' ? 'bg-slate-100 text-slate-600' : 'bg-red-50 text-red-600')))) }}">
                                {{ $ticket->status }}
                            </span>
                        </div>

                        <p class="text-[11px] text-gray-400 font-medium">
                            {{ $ticket->created_at->format('M d, Y') }} • {{ $ticket->created_at->format('h:i A') }}
                        </p>

                        <div class="pt-1">
                            <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-600 font-bold text-[10px] rounded uppercase tracking-wider">
                                {{ $ticket->category }}
                            </span>
                        </div>
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="w-full md:w-3/4 p-4 md:p-6 overflow-y-auto md:overflow-hidden flex-1 flex flex-col bg-gray-50/30 h-full">
                <template x-if="selectedTicket">
                    <div class="flex-1 flex flex-col justify-between h-full min-h-0 space-y-4">
                        
                        <div class="space-y-3 shrink-0">
                            <div class="flex flex-col sm:flex-row justify-between items-start gap-3 border-b border-gray-200 pb-3">
                                <div>
                                    <h2 class="text-base md:text-lg font-bold text-gray-900" x-text="selectedTicket.subject"></h2>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 bg-slate-900 text-white rounded text-[10px] font-bold uppercase tracking-wider" x-text="selectedTicket.category"></span>
                                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 shadow-sm" x-text="'Current Status: ' + selectedTicket.status"></span>
                                    </div>
                                </div>
                                <button @click="updateTicketStatus(selectedTicket.id, selectedTicket.status === 'Closed' ? 'Open' : 'Closed')" 
                                        class="w-full sm:w-auto text-white px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm"
                                        :class="selectedTicket.status === 'Closed' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-slate-700 hover:bg-slate-800'">
                                    <span x-text="selectedTicket.status === 'Closed' ? 'Reopen Ticket Channel' : 'Terminate / Close Ticket'"></span>
                                </button>
                            </div>
                            
                            <p class="text-gray-700 text-xs md:text-sm bg-white p-3.5 rounded-xl border border-gray-200 shadow-sm" x-text="selectedTicket.description"></p>
                            
                            <div class="p-2.5 bg-white border border-gray-200 rounded-xl shadow-sm grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div class="flex items-center gap-2 text-[11px]">
                                    <span class="text-gray-400 font-bold uppercase tracking-wider">Submitted By:</span>
                                    <span class="text-gray-800 font-semibold" x-text="selectedTicket.user ? selectedTicket.user.name : 'N/A'"></span>
                                </div>
                                <div class="flex items-center gap-2 text-[11px] sm:justify-end">
                                    <span class="text-gray-400 font-bold uppercase tracking-wider">Email String:</span>
                                    <span class="text-blue-600 font-medium hover:underline cursor-pointer" x-text="selectedTicket.user ? selectedTicket.user.email : 'N/A'"></span>
                                </div>
                            </div>
                            
                            <div class="p-2.5 bg-white border border-gray-200 rounded-xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500">Update Status Here:</label>
                                <select :disabled="selectedTicket.status == 'Closed'" @change="updateTicketStatus(selectedTicket.id, $event.target.value)" 
                                        class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 text-xs font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all shadow-sm min-w-[180px]">
                                    @foreach(\App\Models\Ticket::getStatuses() as $status)
                                        <option :value="'{{ $status }}'" :selected="selectedTicket.status == '{{ $status }}'">
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-gray-200 flex-1 flex flex-col h-[300px] md:h-auto min-h-0">
                            <h3 class="font-bold text-gray-400 mb-2 text-[11px] uppercase tracking-wider">Communication Logs Thread</h3>
                            
                            <div id="tech-chat-box" 
                                 x-init="$watch('selectedTicket', () => scrollChatBottom())"
                                 class="space-y-3 mb-3 flex-1 overflow-y-auto border border-gray-200 p-4 bg-white rounded-xl shadow-inner flex flex-col min-h-0">
                                <template x-for="msg in selectedTicket.messages" :key="msg.id">
                                    <div class="flex flex-col" :class="msg.user_id == {{ Auth::id() }} ? 'items-end' : 'items-start'">
                                        <div class="flex items-baseline gap-1.5 px-1">
                                            <p class="text-[10px] text-gray-500 font-bold" x-text="msg.user ? msg.user.name : 'Unknown'"></p>
                                            <p class="text-[9px] text-gray-400" x-text="new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })"></p>
                                        </div>
                                        <span class="inline-block px-4 py-2.5 rounded-2xl text-xs md:text-sm font-medium mt-1 max-w-[85%] break-words shadow-sm leading-relaxed" 
                                              :class="msg.user_id == {{ Auth::id() }} ? 'bg-emerald-600 text-white rounded-tr-none' : 'bg-gray-100 border border-gray-200 text-gray-800 rounded-tl-none'"
                                              x-text="msg.content"></span>
                                    </div>
                                </template>
                            </div>
                            
                            <div x-show="selectedTicket.status !== 'Closed'" class="mt-auto shrink-0 pb-1">
                                <form @submit.prevent="sendMessage(selectedTicket, $event.target); scrollChatBottom();" class="space-y-2">
                                    @csrf
                                    <textarea name="content" class="w-full border border-gray-200 rounded-xl p-3 text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all shadow-sm" rows="2" placeholder="Submit technical brief message or diagnostic status information..." required></textarea>
                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 transition text-white font-semibold px-5 py-2 rounded-xl text-xs shadow-sm w-full sm:w-auto uppercase tracking-wider">Send Dispatch Reply</button>
                                    </div>
                                </form>
                            </div>
                            <p x-show="selectedTicket.status == 'Closed'" class="text-red-600 text-xs font-bold mt-auto shrink-0 bg-red-50 border border-red-100 p-3 rounded-xl text-center tracking-wide uppercase">This log framework node channel is locked (Closed Status Instance).</p>
                        </div>
                    </div>
                </template>

                <template x-if="!selectedTicket">
                    <div class="h-full flex-1 flex flex-col items-center justify-center text-center p-6 max-w-xl mx-auto space-y-4">
                        <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-base font-bold text-gray-900">Operations Console Terminal</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Select an active operational ticket case item index log tracking node block pointer model element from the task navigation deck to initiate communication monitoring frameworks.</p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto mt-6">
            @include('components.footer')
        </div>
    </div>

    <script>
        function sendMessage(ticket, formElement) {
            const textarea = formElement.querySelector('textarea');
            const content = textarea.value.trim();

            if (!content || !ticket) return;

            fetch(`/tickets/${ticket.id}/messages`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ content: content, ticket_id: ticket.id })
            })
            .then(response => response.json())
            .then(data => {
                if (data && data.success) {
                    if (!ticket.messages) ticket.messages = [];
                    data.message.created_at = new Date().toISOString();
                    ticket.messages.push(data.message);
                    textarea.value = '';
                    
                    setTimeout(() => {
                        const scrollContainer = document.getElementById('tech-chat-box');
                        if (scrollContainer) scrollContainer.scrollTop = scrollContainer.scrollHeight;
                    }, 50);
                }
            })
            .catch(error => console.error('Error dispatching chat payload message parameters:', error));
        }

        function updateTicketStatus(ticketId, status) {
            fetch(`/tickets/${ticketId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); 
                } else {
                    alert('Configuration updates failed runtime evaluation error processing state change parameter models.');
                }
            })
            .catch(error => console.error('Error executing status modification update router call:', error));
        }
    </script>
</body>
</html>