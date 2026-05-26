<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Show the technician dashboard.
     */
    public function showDashboard() 
    {
        $tickets = Ticket::with('user')->latest()->get();
        
        $statusCounts = [
            'Open'        => Ticket::where('status', 'Open')->count(),
            'In Progress' => Ticket::where('status', 'In Progress')->count(),
            'Pending'     => Ticket::where('status', 'Pending')->count(),
            'Completed'   => Ticket::where('status', 'Completed')->count(),
            'Closed'      => Ticket::where('status', 'Closed')->count(),
            'Denied'      => Ticket::where('status', 'Denied')->count(),
        ];

        $allTickets = Ticket::all();
        $total = $allTickets->count() > 0 ? $allTickets->count() : 1;
        
        $categoryMap = [
            'hardware' => 'Hardware / Device',
            'software' => 'Software / Application',
            'network'  => 'Internet / Network'
        ];

        $categoryData = [];
        foreach ($categoryMap as $dbValue => $displayName) {
            $count = $allTickets->where('category', $dbValue)->count();
            $categoryData[$displayName] = [
                'count'   => $count,
                'percent' => round(($count / $total) * 100)
            ];
        }
        
        return view('dashboard.technician', compact('tickets', 'statusCounts', 'categoryData'));
    }

    /**
     * Show tickets submitted by the authenticated user.
     */
    public function showSubmitted() 
    {
        $tickets = Ticket::with(['messages.user'])
                         ->where('user_id', Auth::id())
                         ->latest()
                         ->get();
                         
        return view('tickets.submitted', compact('tickets'));
    }

    /**
     * Store a new ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'attachments.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachments')) {
            $attachmentPath = $request->file('attachments')[0]->store('attachments', 'public');
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'attachment_path' => $attachmentPath,
            'status' => 'Open',
            'is_read' => true, 
        ]);

        return redirect('/tickets/submitted')->with('success', 'Ticket submitted successfully!');
    }

    /**
     * Mark a ticket as read (for the Employee notification system).
     */
    public function markAsRead($id)
    {
        $ticket = Ticket::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $ticket->is_read = true; 
        $ticket->save(); 
        
        return response()->json(['success' => true]);
    }

    /**
     * Update the status of a ticket (Technician/Admin action).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        
        $ticket = Ticket::findOrFail($id);
        $ticket->status = $request->status;
        $ticket->is_read = false; 
        $ticket->save();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Status updated successfully!');
    }

    /**
     * Add a message to a ticket thread log.
     */
    public function sendMessage(Request $request, $id)
    {
        $request->validate(['content' => 'required|string']);

        $message = Message::create([
            'ticket_id' => (int) $id,
            'user_id'   => Auth::id(),
            'content'   => $request->content
        ]);

        $ticket = Ticket::findOrFail($id);
        if (Auth::user()->role !== 'employee') {
            $ticket->is_read = false;
            $ticket->save();
        }

        $message->load('user');

        return response()->json([
            'success' => true, 
            'message' => $message
        ]);
    }

    /**
     * Show Admin Control Insights Panel View
     */
    public function adminDashboard()
    {
        $tickets = Ticket::with('user')->latest()->take(7)->get();
        $totalTicketsCount = Ticket::count();
        $allTickets = Ticket::all();

        $statusCounts = [
            'Open'        => $allTickets->where('status', 'Open')->count(),
            'In Progress' => $allTickets->where('status', 'In Progress')->count(),
            'Pending'     => $allTickets->where('status', 'Pending')->count(),
            'Completed'   => $allTickets->where('status', 'Completed')->count(),
            'Closed'      => $allTickets->where('status', 'Closed')->count(),
            'Denied'      => $allTickets->where('status', 'Denied')->count(),
        ];

        $categoryMap = [
            'hardware' => 'Hardware / Device',
            'software' => 'Software / Application',
            'network'  => 'Internet / Network'
        ];

        $total = $allTickets->count() > 0 ? $allTickets->count() : 1;
        $categoryData = [];

        foreach ($categoryMap as $dbValue => $displayName) {
            $count = $allTickets->where('category', $dbValue)->count();
            $categoryData[$displayName] = [
                'count'   => $count,
                'percent' => round(($count / $total) * 100)
            ];
        }

        return view('dashboard.admin', compact('statusCounts', 'tickets', 'totalTicketsCount', 'categoryData'));
    }

    /**
     * Display a listing of all support tickets for Admin with filters applied.
     */
    public function adminIndex(Request $request)
    {
        $query = Ticket::with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $tickets = $query->latest()->paginate(10);

        return view('dashboard.tickets.index', compact('tickets'));
    }

    /**
     * View structural ticket payload parameters
     */
    public function adminShow($id)
    {
        $ticket = Ticket::with(['user', 'messages.user'])->findOrFail($id);
        return view('dashboard.tickets.show', compact('ticket'));
    }

    /**
     * Export tickets based on active filter streams.
     */
    public function exportTickets(Request $request)
    {
        $query = Ticket::with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $tickets = $query->orderBy('id', 'desc')->get();
        $exportType = $request->get('type', 'csv');

        if ($exportType === 'csv') {
            $fileName = 'tickets_export_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $columns = ['ID', 'User', 'Subject', 'Category', 'Status', 'Created At'];

            $callback = function() use($tickets, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);

                foreach ($tickets as $ticket) {
                    fputcsv($file, [
                        $ticket->id,
                        $ticket->user->name ?? 'N/A',
                        $ticket->subject,
                        $ticket->category,
                        $ticket->status,
                        $ticket->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        if ($exportType === 'pdf') {
            return view('dashboard.tickets.pdf_print', compact('tickets'));
        }

        return back()->with('error', 'Invalid export selection.');
    }
}