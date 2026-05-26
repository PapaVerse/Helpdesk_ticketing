<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickets Export Summary Report - {{ now()->format('Ymd') }}</title>
    <style>
        /* Configure absolute core page properties */
        @page {
            size: letter;
            margin: 0.5in;
        }

        /* Base Reset & Typography Setup */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b; /* Slate 800 */
            background-color: #f8fafc; /* Subtle grey canvas backdrop for screen view */
            line-height: 1.5;
            font-size: 13px;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Outer document containment cell providing balanced padding gutters */
        .print-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 40px; /* Generous breathing room for left and right margins */
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* Interactive Action Header Options Bar */
        .no-print-bar {
            max-width: 1100px;
            margin: 20px auto 0 auto;
            background-color: #0f172a; /* Slate 900 */
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            box-sizing: border-box;
        }

        /* Action Buttons Wrapper Alignment Cell */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .bar-text {
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
        }

        .bar-text strong {
            color: #ffffff;
        }

        /* Navigation Button Style Link Layout */
        .back-btn {
            padding: 9px 18px;
            background-color: #334155; /* Slate 700 */
            color: #e2e8f0;
            border: 1px solid #475569;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }

        .back-btn:hover {
            background-color: #1e293b;
            color: #ffffff;
            border-color: #64748b;
        }

        .print-btn {
            padding: 9px 18px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: background-color 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .print-btn:hover {
            background-color: #1d4ed8;
        }

        /* Top Title Header Section */
        .report-header {
            border-bottom: 2px solid #334155; /* Slate 700 */
            padding-bottom: 20px;
            margin-bottom: 28px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .company-title {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.025em;
            text-transform: uppercase;
            margin: 0 0 6px 0;
        }

        .report-subtitle {
            font-size: 14px;
            color: #64748b;
            margin: 0;
            font-weight: 500;
        }

        .header-meta-timestamps {
            text-align: right; 
            font-size: 12px; 
            color: #475569;
            line-height: 1.6;
        }

        /* Executive Statistical Summary Grid Layout */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .meta-card {
            background-color: #f8fafc; /* Slate 50 */
            border: 1px solid #e2e8f0; /* Slate 200 */
            border-radius: 6px;
            padding: 12px 16px;
        }

        .meta-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .meta-value {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Master Analytical Data Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-top: 12px;
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border: 1px solid #0f172a;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .ticket-id {
            font-family: "SFMono-Regular", Consolas, "Liberation Mono", Menlo, monospace;
            font-weight: 600;
            color: #64748b;
            white-space: nowrap;
        }

        .user-name {
            font-weight: 600;
            color: #0f172a;
        }

        .ticket-subject {
            font-weight: 500;
            color: #1e293b;
            word-break: break-word;
        }

        /* CSS Status Badge Layout Frameworks */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: center;
            white-space: nowrap;
        }

        .status-open { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .status-in-progress { background-color: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .status-pending { background-color: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe; }
        .status-completed { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .status-closed { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .status-denied { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Print Media Stylesheet Engine Override overrides */
        @media print {
            body {
                background-color: #ffffff;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print-bar {
                display: none !important;
            }
            .print-container {
                padding: 0 !important; /* Let system page setup boundaries control canvas space */
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                box-shadow: none !important;
                min-height: auto !important;
            }
            th {
                background-color: #0f172a !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <div class="no-print-bar">
        <div class="bar-text">
            System Document Target: <strong>Print Layout Preview Mode</strong>
        </div>
        <div class="action-buttons">
            <a href="{{ route('admin.tickets.index') }}" class="back-btn">
                <svg style="width:16px; height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Tickets
            </a>
            
            <button onclick="window.print();" class="print-btn">
                <svg style="width:16px; height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Paper or Save PDF
            </button>
        </div>
    </div>

    <div class="print-container">
        
        <div class="report-header">
            <div class="header-top">
                <div>
                    <h1 class="company-title">Internal IT Operations</h1>
                    <p class="report-subtitle">Support Tickets Master Summary Audit Record</p>
                </div>
                <div class="header-meta-timestamps">
                    <strong>Run Date:</strong> {{ now()->format('M d, Y') }}<br>
                    <strong>Run Time:</strong> {{ now()->format('h:i A') }}
                </div>
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-card">
                <div class="meta-label">Total Records Selected</div>
                <div class="meta-value">{{ $tickets->count() }} Tickets</div>
            </div>
            <div class="meta-card">
                <div class="meta-label">Open / In Progress</div>
                <div class="meta-value">
                    {{ $tickets->whereIn('status', ['Open', 'In Progress'])->count() }} Active
                </div>
            </div>
            <div class="meta-card">
                <div class="meta-label">Resolved / Closed</div>
                <div class="meta-value">
                    {{ $tickets->whereIn('status', ['Completed', 'Closed'])->count() }} Settled
                </div>
            </div>
            <div class="meta-card">
                <div class="meta-label">Report Authentication Code</div>
                <div class="meta-value" style="font-family: monospace; font-size: 12px; text-transform: uppercase;">
                    SYS-{{ substr(md5(now()), 0, 8) }}
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 20%;">Requested By</th>
                    <th style="width: 36%;">Subject Parameter</th>
                    <th style="width: 14%;">Category</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 12%;">Created Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr>
                    <td class="ticket-id">#{{ sprintf("%04d", $ticket->id) }}</td>
                    <td>
                        <span class="user-name">{{ $ticket->user->name ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <div class="ticket-subject">{{ $ticket->subject }}</div>
                    </td>
                    <td style="text-transform: capitalize; font-weight: 500;">
                        {{ str_replace('_', ' ', $ticket->category) }}
                    </td>
                    <td>
                        <span class="badge status-{{ strtolower(str_replace(' ', '-', $ticket->status)) }}">
                            {{ $ticket->status }}
                        </span>
                    </td>
                    <td style="white-space: nowrap; font-size: 12px; color: #64748b; line-height: 1.4;">
                        {{ $ticket->created_at->format('Y-m-d') }}<br>
                        <span style="font-size: 11px; color: #94a3b8;">{{ $ticket->created_at->format('H:i') }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 32px; color: #64748b; font-weight: 500;">
                        No operational tickets found matching the specified parameters.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</body>
</html>