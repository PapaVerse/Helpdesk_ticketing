<footer class="mt-8 mb-4 relative" x-data="{ showModal: null, showTopBtn: false }" @scroll.window="showTopBtn = (window.pageYOffset > 300)">
    
    <button 
        x-show="showTopBtn"
        @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-6 right-6 bg-slate-900 text-white p-3 rounded-xl shadow-lg hover:bg-slate-800 transition z-40 border border-slate-700/50 flex items-center justify-center w-10 h-10 group"
        title="Scroll to Top">
        <svg class="w-4 h-4 transform group-hover:-translate-y-0.5 transition duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"></path>
        </svg>
    </button>

    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 flex flex-col md:flex-row justify-between items-center gap-4 text-gray-400 text-[11px] font-semibold tracking-wider uppercase">
            
            <div class="text-center md:text-left text-gray-500 font-medium normal-case">
                <p>&copy; 2026 IT HelpDesk System. All rights reserved.</p>
            </div>
            
            <div class="text-center md:text-left text-gray-400 font-medium normal-case text-xs">
                <p>Powered by <span class="font-bold text-slate-900">Liknayan Tech Solutions</span></p>
            </div>
            
            <div class="flex items-center gap-4">
                <button @click="showModal = 'privacy'" class="text-[10px] font-bold text-gray-400 hover:text-slate-900 tracking-wider uppercase transition">
                    Privacy Policy
                </button>
                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                <button @click="showModal = 'support'" class="text-[10px] font-bold text-gray-400 hover:text-slate-900 tracking-wider uppercase transition">
                    Support
                </button>
            </div>
        </div>
    </div>

    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/40 backdrop-blur-sm"
         @click.self="showModal = null"
         style="display: none;">

        <div class="bg-white rounded-2xl border border-gray-200 shadow-2xl max-w-lg w-full max-h-[85vh] overflow-y-auto p-6 relative"
             x-show="showModal"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            
            <button @click="showModal = null" class="absolute top-4 right-4 bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-500 w-7 h-7 rounded-lg flex items-center justify-center transition text-sm font-bold shadow-sm">
                ✕
            </button>

            <div x-show="showModal === 'privacy'">
                <div class="flex items-center gap-2 mb-4 border-b border-gray-100 pb-3">
                    <div class="p-1.5 bg-slate-100 text-slate-700 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-13.332 9-18.03 9-23.624 0-1.277-.2-2.51-.577-3.682A11.955 11.955 0 0112 2.714z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Privacy Policy</h3>
                </div>
                
                <div class="space-y-3.5 text-xs text-gray-600 font-medium leading-relaxed">
                    <p class="bg-gray-50 p-3 rounded-xl border border-gray-100/70">We collect info you provide when making support tickets, including your name, email, and the description of the issues.</p>
                    <p class="bg-gray-50 p-3 rounded-xl border border-gray-100/70">Your data is used only to manage support requests, track ticket status, and handle communications between you and technicians.</p>
                    <p class="bg-gray-50 p-3 rounded-xl border border-gray-100/70">We follow standard security actions to ensure your records stay private and safe from unapproved access logs.</p>
                </div>
            </div>

            <div x-show="showModal === 'support'">
                <div class="flex items-center gap-2 mb-4 border-b border-gray-100 pb-3">
                    <div class="p-1.5 bg-slate-100 text-slate-700 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Support Desk info</h3>
                </div>
                
                <div class="bg-emerald-50 border border-emerald-200/60 p-3 rounded-xl mb-4 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full shrink-0"></span>
                    <p>Our team at <span class="font-bold">Liknayan Tech Solutions</span> is ready to assist.</p>
                </div>
                
                <div class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Email Support</span>
                        <span class="font-semibold text-blue-600">support@liknayantech.com</span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Phone Line</span>
                        <span class="font-bold text-gray-900">(046) 555-0123</span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Office Hours</span>
                        <span class="text-gray-500 font-medium">Mon - Fri, 8 AM - 5 PM</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-5 pt-3 border-t border-gray-100 flex justify-end">
                <button @click="showModal = null" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded-xl text-[10px] tracking-wider uppercase transition shadow-sm">
                    Close Panel
                </button>
            </div>
        </div>
    </div>
</footer>