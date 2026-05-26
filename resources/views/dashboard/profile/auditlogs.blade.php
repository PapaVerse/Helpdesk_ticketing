<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen text-gray-800 p-4 md:p-6">

<div class="max-w-7xl mx-auto">
    
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4 bg-white border border-gray-200 p-4 rounded-2xl shadow-sm">
        <div class="text-center sm:text-left flex items-center gap-3">
            <div class="p-2 bg-slate-100 text-slate-700 rounded-xl hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight uppercase">System Audit Logs</h1>
                <p class="text-xs text-gray-500 font-medium">Track and monitor all admin actions performed across the system.</p>
            </div>
        </div>
        <div class="w-full sm:w-auto">
            <a href="/profile" class="w-full sm:w-auto inline-block text-center bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm">
                Back to Profile
            </a>
        </div>
    </div>

    <form method="GET" action="/audit-logs" class="mb-6 bg-white p-5 rounded-xl border border-gray-200 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Start Date</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" 
                   class="w-full border border-gray-200 rounded-xl p-2 text-xs focus:outline-none focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 bg-white transition font-medium text-gray-700">
        </div>
        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">End Date</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" 
                   class="w-full border border-gray-200 rounded-xl p-2 text-xs focus:outline-none focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 bg-white transition font-medium text-gray-700">
        </div>
        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Admin</label>
            <select name="admin_name" class="w-full border border-gray-200 rounded-xl p-2 text-xs focus:outline-none focus:ring-2 focus:ring-slate-500/20 focus:border-slate-500 bg-white transition text-gray-700 font-semibold">
                <option value="">All Admins</option>
                @foreach($admins as $admin)
                    <option value="{{ $admin->admin_name }}" {{ request('admin_name') == $admin->admin_name ? 'selected' : '' }}>
                        {{ $admin->admin_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 px-4 rounded-xl text-[11px] tracking-wider uppercase transition shadow-md flex-1">
                Filter
            </button>
            <a href="/audit-logs" class="border border-gray-200 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold py-2 px-3 rounded-xl text-[11px] tracking-wider uppercase transition shadow-sm text-center">
                Reset
            </a>
        </div>

        <div class="lg:col-span-4 flex justify-end gap-2 mt-2 pt-3 border-t border-gray-100">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider self-center mr-2">Export Options:</span>
            <a href="/audit-logs/export?type=csv" title="Export CSV" class="flex items-center gap-1.5 bg-white hover:bg-emerald-50 border border-gray-200 hover:border-emerald-200 text-emerald-700 px-3 py-1.5 rounded-lg text-[10px] font-bold tracking-wider uppercase transition shadow-sm">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> CSV
            </a>
            <a href="/audit-logs/export?type=pdf" title="Export PDF" class="flex items-center gap-1.5 bg-white hover:bg-rose-50 border border-gray-200 hover:border-rose-200 text-rose-700 px-3 py-1.5 rounded-lg text-[10px] font-bold tracking-wider uppercase transition shadow-sm">
                <i data-lucide="file-text" class="w-4 h-4"></i> PDF
            </a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 md:p-5 border-b border-gray-200 bg-gray-50/50">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">Activity History Log</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-gray-400 uppercase text-[10px] font-bold tracking-wider">
                        <th class="px-6 py-3.5">Admin</th>
                        <th class="px-6 py-3.5">Action Performed</th>
                        <th class="px-6 py-3.5">Target User</th>
                        <th class="px-6 py-3.5">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700 bg-white">
                    @foreach($auditLogs as $log)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $log->admin_name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2.5">
                                @php
                                    $userRole = \App\Models\User::where('email', $log->target_user)->value('role');
                                    $dotColor = match($userRole) {
                                        'admin' => 'bg-slate-900',
                                        'technician' => 'bg-amber-500',
                                        'employee' => 'bg-emerald-500',
                                        default => 'bg-gray-400',
                                    };
                                @endphp
                                <span class="w-2 h-2 {{ $dotColor }} rounded-full inline-block shrink-0 shadow-sm"></span>
                                <span class="text-gray-700 font-medium">{{ $log->action }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-blue-600 font-semibold">{{ $log->target_user }}</td>
                        <td class="px-6 py-4 text-gray-500 font-medium" title="{{ $log->created_at }}">
                            {{ $log->created_at->format('M d, Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-gray-50/50 px-6 py-4 border-t border-gray-200">
            {{ $auditLogs->links() }}
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>

</body>
</html>