<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class ProfileController extends Controller
{
    // Index now only manages User data
    public function index() 
    {
        $users = User::all();
        return view('dashboard.profile.admin-profile', compact('users'));
    }

    // New method for the dedicated audit logs page

    

public function showAuditLogs(Request $request) 
{
    $query = AuditLog::query();

    // Filter by Date
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    if ($request->filled('end_date')) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }

    // Filter by Admin
    if ($request->filled('admin_name')) {
        $query->where('admin_name', $request->admin_name);
    }

    // FIX: Change ->get() to ->paginate(10)
    $auditLogs = $query->latest()->paginate(10);
    
    // Maintain filter parameters when clicking page numbers
    $auditLogs->appends($request->query());
    
    // Get unique admin names for the dropdown
    $admins = AuditLog::select('admin_name')->distinct()->get();

    return view('dashboard.profile.auditlogs', compact('auditLogs', 'admins'));
}






public function updateProfile(Request $request) 
{
    $user = Auth::user();
    
    $request->validate([
        'name' => 'required|string|max:255',
        'password' => 'nullable|min:6'
    ]);

    $oldName = $user->name;
    $user->name = $request->name;
    
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    $user->save();

    // ADD THIS BLOCK TO AUDIT THE CHANGE
    \App\Models\AuditLog::create([
        'admin_name' => Auth::user()->name,
        'action' => "Updated profile name from '$oldName' to '$user->name'",
        'target_user' => $user->email,
    ]);

    return back()->with('success', 'Profile updated successfully!');
}

    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'active'
        ]);

        AuditLog::create([
            'admin_name' => Auth::user()->name,
            'action' => "Created new user: " . $user->role,
            'target_user' => $user->email,
        ]);

        return back()->with('success', 'User created successfully!');
    }

    public function updateStatus(User $user) 
    {
        $oldStatus = $user->status;
        $user->status = ($user->status === 'active') ? 'inactive' : 'active';
        $user->save();

        AuditLog::create([
            'admin_name' => Auth::user()->name,
            'action' => "Changed status from $oldStatus to $user->status",
            'target_user' => $user->email,
        ]);

        return back()->with('success', 'User status updated!');
    }

    public function overridePassword(Request $request) 
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'new_password' => 'required|min:6'
        ]);

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->new_password);
        $user->save();

        AuditLog::create([
            'admin_name' => Auth::user()->name,
            'action' => 'Password overridden',
            'target_user' => $user->email,
        ]);

        return back()->with('success', 'User password has been updated!');
    }

    public function exportAuditLogs(Request $request) 
{
    $logs = AuditLog::latest()->get();

    // PDF Export Logic
    if ($request->type === 'pdf') {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.auditlogs', ['auditLogs' => $logs]);
        return $pdf->download('audit_logs_' . date('Y-m-d') . '.pdf');
    }

    // CSV Export Logic
    $filename = "audit_logs_" . date('Y-m-d') . ".csv";
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    $callback = function() use ($logs) {
        $handle = fopen('php://output', 'w');
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel
        fputcsv($handle, ['Admin', 'Action', 'Target User', 'Timestamp']);
        foreach ($logs as $log) {
            fputcsv($handle, [$log->admin_name, $log->action, $log->target_user, $log->created_at]);
        }
        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);

    if ($request->type === 'pdf') {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.auditlogs', ['logs' => AuditLog::all()]);
        return $pdf->download('audit_logs.pdf');
    }
}
    
}