<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 font-sans" x-data="{ previewImageSrc: null }">

    <div class="pt-6 px-4 md:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-center max-w-6xl mx-auto gap-4 bg-white border border-slate-200 p-4 rounded-2xl shadow-sm">
            <div class="text-center sm:text-left flex items-center gap-3">
                <div class="p-2.5 bg-blue-50 text-blue-700 rounded-xl hidden sm:block border border-blue-100/50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight uppercase">MY TICKETS</h1>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Review and manage your workspace issue history logs.</p>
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
                    <button class="relative p-2.5 text-slate-500 hover:text-blue-600 hover:bg-slate-50 rounded-xl transition border border-transparent hover:border-slate-200 focus:outline-none">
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

                <div class="relative w-full sm:w-auto" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" 
                            class="w-full sm:w-auto flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl shadow-sm transition-all text-xs font-bold tracking-wider uppercase focus:outline-none">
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
                        
                        <a href="/employee/dashboard" class="block px-4 py-2.5 text-xs font-semibold hover:bg-slate-50 text-slate-700 border-b border-slate-100 transition">Dashboard</a>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-bold hover:bg-rose-50 text-rose-600 transition tracking-wide uppercase">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 md:p-8 max-w-6xl mx-auto min-h-[calc(100vh-140px)] md:min-h-0 md:h-[78vh] bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row overflow-hidden my-6" 
          x-data="{ 
            selectedTicket: null, 
            search: '', 
            category: 'all', 
            ticketTab: 'details',
            tickets: {{ json_encode($tickets->load('messages.user')) }},
            isImage(path) {
                if(!path) return false;
                const ext = path.split('.').pop().toLowerCase();
                return ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'].includes(ext);
            },
            isPdf(path) {
                if(!path) return false;
                return path.split('.').pop().toLowerCase() === 'pdf';
            },
            scrollChatBottom() {
                this.$nextTick(() => {
                    const el = document.getElementById('chat-scroll-box');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }
          }">
        
        <div class="w-full md:w-1/3 border-b md:border-b-0 md:border-r border-slate-200 flex flex-col h-[360px] md:h-full shrink-0">
            <div class="p-4 bg-slate-50/70 border-b font-bold text-xs text-slate-400 tracking-wider uppercase">Support Threads Feed</div>
            
            <div class="p-4 border-b bg-slate-50/40 space-y-3">
                <div class="relative">
                    <input type="text" x-model="search" placeholder="Search subject..." class="w-full pl-3 pr-4 py-2.5 border border-slate-200 rounded-xl text-xs bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                </div>
                <select x-model="category" class="w-full p-2.5 border border-slate-200 rounded-xl text-xs bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-medium text-slate-700">
                    <option value="all">All Categories</option>
                    <option value="hardware">Hardware</option>
                    <option value="software">Software</option>
                    <option value="network">Network</option>
                </select>
            </div>
            
            <div class="flex-1 overflow-y-auto divide-y divide-slate-100 max-h-[220px] md:max-h-none">
                <template x-for="ticket in tickets.filter(t => (category === 'all' || t.category === category) && t.subject.toLowerCase().includes(search.toLowerCase()))" :key="ticket.id">
                <button @click="if (ticket.status !== 'Closed') {
                            selectedTicket = ticket;
                            ticketTab = 'details';
                            scrollChatBottom();
                            $el.querySelector('.indicator').classList.replace('bg-green-500', 'bg-slate-400');
                            $el.querySelector('h4').classList.replace('font-bold', 'font-medium');
                            fetch('/tickets/' + ticket.id + '/read', {
                                method: 'POST',
                                headers: { 
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json'
                                }
                            });
                        }"
                        :class="selectedTicket && selectedTicket.id === ticket.id ? 'bg-slate-50 border-blue-600' : 'border-transparent hover:bg-slate-50/50'"
                        class="w-full text-left p-4 transition border-l-4 flex items-start gap-3 relative">
                    
                    <div class="indicator mt-1.5 w-2 h-2 rounded-full shrink-0" :class="ticket.is_read ? 'bg-slate-300' : 'bg-green-500'"></div>
                    
                    <div class="space-y-1 w-full">
                        <h4 class="text-slate-900 text-xs font-semibold line-clamp-1 pr-2" :class="ticket.is_read ? 'font-medium' : 'font-bold'" x-text="ticket.subject + (ticket.status == 'Closed' ? ' (Closed)' : '')"></h4>
                        <p class="text-[10px] text-slate-400 font-medium" x-text="new Date(ticket.created_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric'}) + ' • ' + new Date(ticket.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></p>
                        
                        <div class="pt-1 flex items-center gap-1.5">
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[9px] font-bold uppercase tracking-wider" x-text="ticket.category"></span>
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider" 
                                  :class="{
                                      'bg-blue-50 text-blue-600': ticket.status === 'Open',
                                      'bg-amber-50 text-amber-700': ticket.status === 'Pending',
                                      'bg-emerald-50 text-emerald-600': ticket.status === 'Completed' || ticket.status === 'Resolved' || ticket.status === 'Closed'
                                  }" x-text="ticket.status"></span>
                        </div>
                    </div>
                </button>
                </template>
            </div>
        </div>

        <div class="w-full md:w-2/3 p-4 md:p-6 flex-1 flex flex-col min-h-[500px] bg-slate-50/30 md:min-h-0 md:h-full overflow-hidden">
            <template x-if="selectedTicket">
                <div class="flex-1 flex flex-col h-full min-h-0 space-y-4">
                    <div class="shrink-0">
                        <div class="flex flex-col sm:flex-row justify-between items-start gap-2 border-b border-slate-200/80 pb-4">
                            <div>
                                <h2 class="text-base font-bold text-slate-900 tracking-tight" x-text="selectedTicket.subject"></h2>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="inline-block px-2 py-0.5 bg-slate-900 text-white rounded text-[10px] font-bold uppercase tracking-wider" x-text="selectedTicket.category"></span>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider"
                                          :class="{
                                              'bg-blue-100 text-blue-800': selectedTicket.status === 'Open',
                                              'bg-amber-100 text-amber-900': selectedTicket.status === 'Pending',
                                              'bg-emerald-100 text-emerald-800': selectedTicket.status === 'Completed' || selectedTicket.status === 'Resolved' || selectedTicket.status === 'Closed'
                                          }" x-text="selectedTicket.status"></span>
                                </div>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 self-start sm:self-center bg-white border border-slate-200 px-3 py-1.5 rounded-xl shadow-xs" x-text="new Date(selectedTicket.created_at).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' })"></p>
                        </div>

                        <div class="flex gap-2 mt-4 p-1 bg-slate-200/60 rounded-xl max-w-xs">
                            <button @click="ticketTab = 'details'"
                                    :class="ticketTab === 'details' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="flex-1 text-center py-2 px-3 text-xs font-bold rounded-lg transition-all tracking-wide uppercase">
                                Details
                            </button>
                            <button @click="ticketTab = 'communication'; scrollChatBottom();"
                                    :class="ticketTab === 'communication' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                                    class="flex-1 text-center py-2 px-3 text-xs font-bold rounded-lg transition-all tracking-wide uppercase">
                                Communication
                            </button>
                        </div>
                    </div>

                    <div x-show="ticketTab === 'details'" class="flex-1 flex flex-col min-h-0 overflow-y-auto space-y-4">
                        <p class="text-slate-700 leading-relaxed text-xs md:text-sm bg-white p-4 rounded-xl border border-slate-200 shadow-sm" x-text="selectedTicket.description"></p>
                        
                        <template x-if="selectedTicket.attachment_path">
                            <div class="p-4 border border-dashed border-slate-300 bg-white rounded-xl shadow-sm">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Attached Problem Evidence File:</p>
                                
                                <template x-if="isImage(selectedTicket.attachment_path)">
                                    <div class="relative group max-w-xs overflow-hidden rounded-xl border bg-slate-50 shadow-sm cursor-zoom-in">
                                        <img :src="'/storage/' + selectedTicket.attachment_path" 
                                             @click="previewImageSrc = '/storage/' + selectedTicket.attachment_path"
                                             class="max-h-32 w-auto object-contain mx-auto transition group-hover:scale-105 duration-200">
                                    </div>
                                </template>

                                <template x-if="isPdf(selectedTicket.attachment_path)">
                                    <a :src="'/storage/' + selectedTicket.attachment_path" 
                                       target="_blank" 
                                       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 rounded-xl text-xs font-bold shadow-sm transition-all">
                                        <svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-blue-600 hover:underline">View Attached Document (PDF)</span>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div x-show="ticketTab === 'communication'" class="flex-1 flex flex-col min-h-0 overflow-hidden">
                        <h3 class="font-bold text-slate-400 mb-2 text-[11px] uppercase tracking-wider shrink-0">Communication Logs Thread</h3>
                        
                        <div id="chat-scroll-box" 
                             x-init="$watch('selectedTicket', () => scrollChatBottom())"
                             class="space-y-3 mb-4 flex-1 min-h-[250px] md:min-h-0 overflow-y-auto border border-slate-200 p-4 bg-white rounded-xl shadow-inner flex flex-col">
                            <template x-for="msg in selectedTicket.messages" :key="msg.id">
                                <div class="flex flex-col" :class="msg.user_id == {{ Auth::id() }} ? 'items-end' : 'items-start'">
                                    <div class="flex items-baseline gap-1.5 px-1">
                                        <p class="text-[10px] text-slate-500 font-bold" x-text="msg.user ? msg.user.name : 'Unknown'"></p>
                                        <p class="text-[9px] text-slate-400 font-medium" x-text="new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })"></p>
                                    </div>
                                    <span class="inline-block px-3.5 py-2 rounded-2xl text-xs md:text-sm mt-1 max-w-[85%] break-words shadow-xs" 
                                          :class="msg.user_id == {{ Auth::id() }} ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-slate-100 border border-slate-200 text-slate-800 rounded-tl-none'"
                                          x-text="msg.content"></span>
                                </div>
                            </template>
                        </div>
                        
                        <div x-show="selectedTicket.status !== 'Closed'" class="mt-auto shrink-0">
                            <form @submit.prevent="sendMessage(selectedTicket, $event.target); scrollChatBottom();" class="space-y-2">
                                @csrf
                                <textarea name="content" class="w-full border border-slate-200 rounded-xl p-3 text-xs md:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-inner" rows="2" placeholder="Write message string parameter descriptive text payload response feedback..." required></textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold tracking-wider uppercase transition shrink-0 shadow-sm w-full sm:w-auto">Send Message</button>
                                </div>
                            </form>
                        </div>
                        <p x-show="selectedTicket.status == 'Closed'" class="text-rose-600 text-xs font-bold mt-auto bg-rose-50 border border-rose-100 p-3 rounded-xl text-center tracking-wide uppercase shrink-0">This issue channel framework instance container thread loop profile is resolved/closed.</p>
                    </div>
                </div>
            </template>

            <template x-if="!selectedTicket">
                <div class="h-full flex-1 flex flex-col items-center justify-center text-center p-6 max-w-xl mx-auto space-y-6 my-auto">
                    <div class="p-4 bg-slate-100 text-slate-400 rounded-full border border-slate-200/60 animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-slate-900 tracking-tight uppercase">Support Workspace Console Overview</h3>
                        <p class="text-xs text-slate-400 font-medium">Pick an active event stream history list model node component data parameter item from the navigation column panel to examine structural tracking info details.</p>
                    </div>

                    <div class="grid grid-cols-3 gap-3 w-full text-left">
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Filed</div>
                            <div class="text-xl font-extrabold text-slate-900 mt-0.5" x-text="tickets.length">0</div>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm">
                            <div class="text-[10px] font-bold text-amber-500 uppercase tracking-wider">Pending</div>
                            <div class="text-xl font-extrabold text-amber-600 mt-0.5" x-text="tickets.filter(t => t.status === 'Pending' || t.status === 'Open').length">0</div>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm">
                            <div class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider">Settled</div>
                            <div class="text-xl font-extrabold text-emerald-600 mt-0.5" x-text="tickets.filter(t => t.status === 'Closed' || t.status === 'Completed' || t.status === 'Resolved').length">0</div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <span class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-lg border border-slate-200/60 shadow-xs">
                            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                            Ticket Request Intake
                        </span>
                    </div>          
                </div>
            </template>
        </div>
    </div>

    <div x-show="previewImageSrc" x-cloak class="fixed inset-0 bg-slate-950/80 backdrop-blur-xs z-[200] flex items-center justify-center p-4 cursor-zoom-out" @click="previewImageSrc = null">
        <div class="relative max-w-4xl max-h-full">
            <img :src="previewImageSrc" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl object-contain">
            <button @click="previewImageSrc = null" class="absolute -top-10 right-0 text-white hover:text-slate-300 text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                ✕ Close
            </button>
        </div>
    </div>

<script>
    function sendMessage(ticket, formElement) {
        const textarea = formElement.querySelector('textarea');
        const content = textarea.value.trim();

        if (!content) return;

        fetch(`/tickets/${ticket.id}/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                content: content,
                ticket_id: ticket.id 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (!ticket.messages) ticket.messages = [];
                data.message.created_at = new Date().toISOString(); 
                ticket.messages.push(data.message);
                textarea.value = '';
                
                setTimeout(() => {
                    const scrollContainer = document.getElementById('chat-scroll-box');
                    if (scrollContainer) scrollContainer.scrollTop = scrollContainer.scrollHeight;
                }, 50);
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>

<div class="max-w-6xl mx-auto px-4 mt-6 mb-8">
    @include('components.footer')
</div>
</body>
</html>