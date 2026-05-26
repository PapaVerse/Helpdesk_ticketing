<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile Management</title>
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
        <h2 class="text-white text-sm font-bold tracking-wider uppercase animate-pulse">Loading Profile...</h2>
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight uppercase">Profile & User Settings</h1>
                    <p class="text-xs text-gray-500 font-medium">Manage your info, change user passwords, and create accounts.</p>
                </div>
            </div>
            
            <div class="relative group w-full md:w-auto">
                <button class="w-full md:w-auto flex items-center justify-between space-x-2 bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm">
                    <span>Menu Options</span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                
                <div class="absolute right-0 mt-2 w-full md:w-48 bg-white border border-gray-200 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden">
                    <div class="px-4 py-2 text-[10px] text-gray-400 uppercase font-bold tracking-wider bg-gray-50/50 border-b border-gray-100">Navigation</div>
                    <a href="/admin/dashboard" class="block px-4 py-2.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">Dashboard</a>
                    <a href="/audit-logs" class="block px-4 py-2.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">Audit Logs</a>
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

        <div class="max-w-7xl mx-auto">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 mb-6 rounded-xl shadow-sm flex justify-between items-center text-xs font-semibold" id="success-alert">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="document.getElementById('success-alert').remove()" class="text-emerald-800 font-bold hover:opacity-70 ml-4">✕</button>
                </div>
                
                <script>
                    setTimeout(function() {
                        const alert = document.getElementById('success-alert');
                        if (alert) {
                            alert.style.transition = "opacity 0.4s ease";
                            alert.style.opacity = "0";
                            setTimeout(() => alert.remove(), 400);
                        }
                    }, 3000);
                </script>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">My Account Settings</h2>
                        
                        <div class="flex justify-center mb-6">
                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-950 flex items-center justify-center text-white text-xl font-black shadow-inner tracking-wider border border-slate-700/50">
                                {{ collect(explode(' ', Auth::user()->name))->map(fn($n) => $n[0] ?? '')->take(2)->implode('') }}
                            </div>
                        </div>
                        
                        <form action="/profile/update" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Your Name</label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}" required
                                       class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm font-semibold text-gray-800">
                            </div>
                            
                            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 rounded-xl text-[11px] tracking-wider uppercase transition shadow-md pt-3">
                                Save Profile Info
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-red-500 mb-4">Override User Password</h2>
                        
                        <form action="/users/override-password" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">User Email Address</label>
                                <input type="email" name="email" placeholder="user@example.com" required
                                       class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 bg-white transition shadow-sm font-medium">
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">New Password</label>
                                <input type="password" name="new_password" placeholder="••••••••" required
                                       class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 bg-white transition shadow-sm">
                            </div>
                            
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-[11px] tracking-wider uppercase transition shadow-md pt-3">
                                Force Password Update
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm mb-6">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Create New Account</h2>
                <form action="/users" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Full Name</label>
                        <input type="text" name="name" placeholder="Full Name" required 
                               class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm font-medium">
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Email Address</label>
                        <input type="email" name="email" placeholder="email@example.com" required 
                               class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm peer font-medium">
                        <p class="mt-1 hidden peer-invalid:block text-red-500 text-[10px] font-bold tracking-wide uppercase">Please enter a valid email address.</p>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Password</label>
                        <input type="password" name="password" placeholder="••••••••" required 
                               class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required 
                               class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Account Role</label>
                        <select name="role" class="w-full border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm text-gray-700 font-semibold">
                            <option value="employee">Employee</option>
                            <option value="technician">Technician</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-[11px] tracking-wider uppercase transition shadow-md pt-3 md:col-span-2">
                        Create User Account
                    </button>
                </form>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">System Users</h2>
                        <p class="text-[11px] text-gray-400 font-medium mt-0.5">Filter system users and manage account status.</p>
                    </div>
                    <input type="text" id="userSearch" placeholder="Search users by name or email..." 
                           class="border border-gray-200 rounded-xl p-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-white transition shadow-sm w-full md:w-64 font-medium" 
                           onkeyup="filterUsers()">
                </div>

                <div class="flex border-b border-gray-200 bg-gray-50/50 text-[11px] font-bold tracking-wider uppercase rounded-xl overflow-hidden p-1 gap-1 mb-4">
                    <button onclick="showTab('admin')" id="btn-admin" class="flex-1 py-2.5 text-center transition rounded-lg bg-white text-slate-900 shadow-sm border border-gray-200/50 font-black">Administrators</button>
                    <button onclick="showTab('technician')" id="btn-technician" class="flex-1 py-2.5 text-center transition rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 font-semibold">Technicians</button>
                    <button onclick="showTab('employee')" id="btn-employee" class="flex-1 py-2.5 text-center transition rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 font-semibold">Employees</button>
                </div>

                <div class="overflow-x-auto">
                    @foreach(['admin', 'technician', 'employee'] as $role)
                        <div id="tab-{{ $role }}" class="{{ $role === 'admin' ? 'block' : 'hidden' }}">
                            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[500px]">
                                <thead>
                                    <tr class="border-b border-gray-200 bg-gray-50/70 text-gray-400 uppercase text-[10px] font-bold tracking-wider">
                                        <th class="px-4 py-3">Name</th>
                                        <th class="px-4 py-3">Email Address</th>
                                        <th class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="body-{{ $role }}" class="divide-y divide-gray-100 text-xs font-medium text-gray-700 bg-white">
                                    @foreach($users->where('role', $role) as $user)
                                    <tr class="hover:bg-slate-50/80 transition user-row" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                                        <td class="px-4 py-3.5 font-bold text-gray-900 user-name">{{ $user->name }}</td>
                                        <td class="px-4 py-3.5 text-blue-600 font-medium user-email">{{ $user->email }}</td>
                                        <td class="px-4 py-3.5">
                                            <form action="/users/{{ $user->id }}/status" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="px-2.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider transition hover:opacity-85 shadow-sm {{ $user->status == 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50' : 'bg-rose-50 text-rose-700 border border-rose-200/50' }}">
                                                    {{ ucfirst($user->status) }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="pagination-{{ $role }}" class="mt-4 flex justify-center gap-2"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto mt-6">
            @include('components.footer')
        </div>
    </div>

    <script>
        // Dropdown menu close listener
        window.addEventListener('click', function(event) {
            const menu = document.getElementById('nav-menu');
            if (menu && !event.target.closest('.group')) {
                menu.classList.add('hidden');
            }
        });

        function filterUsers() {
            const query = document.getElementById('userSearch').value.toLowerCase();
            const rows = document.querySelectorAll(`#tab-${currentRole} .user-row`);
            
            rows.forEach(row => {
                const nameCell = row.querySelector('.user-name');
                const emailCell = row.querySelector('.user-email');
                
                const originalName = nameCell.getAttribute('data-original-name') || nameCell.innerText;
                const originalEmail = emailCell.getAttribute('data-original-email') || emailCell.innerText;
                
                if (!nameCell.getAttribute('data-original-name')) nameCell.setAttribute('data-original-name', originalName);
                if (!emailCell.getAttribute('data-original-email')) emailCell.setAttribute('data-original-email', originalEmail);
                
                const isVisible = originalName.toLowerCase().includes(query) || originalEmail.toLowerCase().includes(query);
                row.style.display = isVisible ? '' : 'none';
                
                nameCell.innerHTML = query ? highlight(originalName, query) : originalName;
                emailCell.innerHTML = query ? highlight(originalEmail, query) : originalEmail;
            });
        }

        function highlight(text, query) {
            if (!query) return text;
            const escapedQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(`(${escapedQuery})`, 'gi');
            return text.replace(regex, '<span class="bg-amber-200/80 px-0.5 rounded text-gray-900 font-bold">$1</span>');
        }

        let currentRole = 'admin';
        function showTab(role) {
            currentRole = role;
            document.querySelectorAll('[id^="tab-"]').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('button[id^="btn-"]').forEach(el => {
                el.className = "flex-1 py-2.5 text-center transition rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 font-semibold";
            });
            
            document.getElementById('tab-' + role).classList.remove('hidden');
            const activeBtn = document.getElementById('btn-' + role);
            activeBtn.className = "flex-1 py-2.5 text-center transition rounded-lg bg-white text-slate-900 shadow-sm border border-gray-200/50 font-black";
            
            document.getElementById('userSearch').value = '';
            filterUsers();
        }
    </script>
</body>
</html>