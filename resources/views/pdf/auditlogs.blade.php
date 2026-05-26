<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs Summary Report - {{ now()->format('Ymd') }}</title>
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

        /* Fallback Table Layout for Executive Summary Cards */
        .meta-table-row {
            width: 100%;
            margin-bottom: 32px;
            border-collapse: separate;
            border-spacing: 16px 0;
            margin-left: -16px;
            margin-right: -16px;
        }

        .meta-card-cell {
            width: 33.333%;
            background-color: #f8fafc; /* Slate 50 */
            border: 1px solid #e2e8f0; /* Slate 200 */
            border-radius: 6px;
            padding: 12px 16px;
            vertical-align: top;
            text-align: left;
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

        /* Master Data Table Styles */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-top: 12px;
            page-break-inside: auto;
        }

        .data-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .data-table th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border: 1px solid #0f172a;
        }

        .data-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
            border-left: none;
            border-right: none;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .user-name {
            font-weight: 600;
            color: #0f172a;
        }

        .action-text {
            font-weight: 500;
            color: #1e293b;
            word-break: break-word;
        }

        /* CRITICAL FOR PDF GENERATORS: Absolute protection against capturing layout elements */
        .hidden-print-element {
            display: flex !important;
        }

        @media print {
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            /* Double-layer removal configuration */
            .no-print-bar, .hidden-print-element, #utility-strip {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                opacity: 0 !important;
                overflow: hidden !important;
            }
            .print-container {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                box-shadow: none !important;
                min-height: auto !important;
            }
            .data-table th {
                background-color: #0f172a !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>


    <div class="print-container">
        
        <div class="report-header">
            <div class="header-top">
                <div>
                    <h1 class="company-title">Security & Governance Audit</h1>
                    <p class="report-subtitle">System Access & Configuration Activity Tracker</p>
                </div>
                <div class="header-meta-timestamps">
                    <strong>Run Date:</strong> {{ now()->format('M d, Y') }}<br>
                    <strong>Run Time:</strong> {{ now()->format('h:i A') }}
                </div>
            </div>
        </div>

        <table class="meta-table-row">
            <tr>
                <td class="meta-card-cell">
                    <div class="meta-label">Total Logged Activities</div>
                    <div class="meta-value">{{ count($auditLogs) }} Records</div>
                </td>
                <td class="meta-card-cell">
                    <div class="meta-label">Export Scope</div>
                    <div class="meta-value">Administrative Actions</div>
                </td>
                <td class="meta-card-cell">
                    <div class="meta-label">Report Security Hash</div>
                    <div class="meta-value" style="font-family: monospace; font-size: 12px; text-transform: uppercase;">
                        SEC-{{ substr(md5(now()), 0, 8) }}
                    </div>
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Admin</th>
                    <th style="width: 35%;">Action Executed</th>
                    <th style="width: 22%;">Target User</th>
                    <th style="width: 18%;">Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                <tr>
                    <td>
                        <span class="user-name">{{ $log->admin_name }}</span>
                    </td>
                    <td>
                        <div class="action-text">{{ $log->action }}</div>
                    </td>
                    <td>
                        <span class="user-name" style="color: #475569;">{{ $log->target_user }}</span>
                    </td>
                    <td style="white-space: nowrap; font-size: 12px; color: #64748b; line-height: 1.4;">
                        {{ $log->created_at->format('Y-m-d') }}<br>
                        <span style="font-size: 11px; color: #94a3b8;">{{ $log->created_at->format('H:i') }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 32px; color: #f9f9fa; font-weight: 500;">
                        No historical system audit modifications recorded inside this query window.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</body>
</html>