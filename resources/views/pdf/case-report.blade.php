<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Case Report - {{ $case->case_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 3px solid #1E3A8A; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { color: #1E3A8A; font-size: 22px; margin: 0; }
        .header h2 { color: #F59E0B; font-size: 16px; margin: 5px 0; font-weight: normal; }
        .header p { color: #666; font-size: 10px; margin: 2px 0; }
        .meta-bar { background: #f8f9fa; border-left: 4px solid #1E3A8A; padding: 8px 12px; margin-bottom: 20px; font-size: 11px; }
        .meta-bar table { width: 100%; }
        .meta-bar td { padding: 2px 8px; }
        .meta-bar .label { font-weight: bold; color: #1E3A8A; width: 130px; }
        .risk-high { color: #dc2626; font-weight: bold; }
        .risk-medium { color: #f59e0b; font-weight: bold; }
        .risk-low { color: #16a34a; font-weight: bold; }
        section { margin-bottom: 20px; }
        section h3 { background: #1E3A8A; color: white; padding: 6px 10px; font-size: 12px; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 1px; }
        section h4 { color: #1E3A8A; font-size: 11px; margin: 8px 0 4px 0; border-bottom: 1px solid #ddd; padding-bottom: 3px; }
        table.details { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.details th, table.details td { border: 1px solid #ddd; padding: 5px 8px; text-align: left; }
        table.details th { background: #f5f5f5; font-size: 10px; }
        .intervention-item { padding: 4px 0; }
        .log-entry { padding: 4px 0 4px 10px; border-left: 2px solid #1E3A8A; margin-bottom: 6px; }
        .log-entry .date { color: #666; font-size: 10px; }
        .log-entry .note { color: #333; font-size: 11px; }
        .signature-area { margin-top: 40px; }
        .signature-area table { width: 100%; }
        .signature-area td { width: 33%; text-align: center; }
        .signature-line { border-top: 1px solid #333; width: 180px; margin: 0 auto; padding-top: 5px; font-size: 10px; }
        .footer { text-align: center; font-size: 8px; color: #999; margin-top: 30px; border-top: 1px solid #ddd; padding-top: 8px; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $settings['agency_name'] ?? 'Social Welfare Office' }}</h1>
        <p>{{ $settings['agency_address'] ?? '' }}</p>
        <h2>CASE REPORT</h2>
    </div>

    <div class="meta-bar">
        <table>
            <tr>
                <td class="label">Case No:</td>
                <td><strong>{{ $case->case_number }}</strong></td>
                <td class="label">Date Filed:</td>
                <td>{{ $case->opening_date->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td class="label">Case Type:</td>
                <td>{{ $case->case_type }}</td>
                <td class="label">Status:</td>
                <td>{{ ucfirst($case->status) }}</td>
            </tr>
            <tr>
                <td class="label">Risk Level:</td>
                <td class="risk-{{ $case->risk_level }}">{{ ucfirst($case->risk_level) }}</td>
                <td class="label">Social Worker:</td>
                <td>{{ $case->socialWorker->name ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <section>
        <h3>Beneficiary Information</h3>
        <table class="details">
            <tr><th width="150">Full Name</th><td>{{ $case->beneficiary->user->name ?? $case->beneficiary->first_name ?? 'N/A' }} {{ $case->beneficiary->last_name ?? '' }}</td></tr>
            <tr><th>Date of Birth</th><td>{{ isset($case->beneficiary->date_of_birth) ? $case->beneficiary->date_of_birth->format('F d, Y') : 'N/A' }}</td></tr>
            <tr><th>Gender</th><td>{{ $case->beneficiary->gender ?? 'N/A' }}</td></tr>
            <tr><th>Civil Status</th><td>{{ $case->beneficiary->civil_status ?? 'N/A' }}</td></tr>
            <tr><th>Contact No.</th><td>{{ $case->beneficiary->phone ?? 'N/A' }}</td></tr>
            <tr><th>Address</th><td>
                {{ $case->beneficiary->address_street ?? '' }},
                {{ $case->beneficiary->address_barangay ?? '' }},
                {{ $case->beneficiary->address_city ?? '' }},
                {{ $case->beneficiary->address_province ?? '' }}
            </td></tr>
            <tr><th>Category</th><td>{{ $case->beneficiary->beneficiary_category ?? 'N/A' }}</td></tr>
        </table>
    </section>

    <section>
        <h3>Case Background</h3>
        <p style="margin: 0 0 8px 0;">{{ $case->background ?? 'No background information provided.' }}</p>
        @if($case->presenting_concern)
            <h4>Presenting Concern</h4>
            <p style="margin: 0 0 8px 0;">{{ $case->presenting_concern }}</p>
        @endif
        @if($case->assessment)
            <h4>Initial Assessment</h4>
            <p style="margin: 0;">{{ $case->assessment }}</p>
        @endif
    </section>

    <section>
        <h3>Intervention Plan</h3>
        @if(($case->interventions ?? collect())->count() > 0)
            @foreach($case->interventions as $intervention)
                <div class="intervention-item">
                    <strong>{{ $intervention->title }}</strong> ({{ $intervention->status ?? 'Pending' }})
                    <p style="margin: 2px 0 0 10px; font-size: 10px;">{{ $intervention->description }}</p>
                </div>
            @endforeach
        @else
            <p style="margin: 0; color: #666;">No intervention plan recorded.</p>
        @endif
    </section>

    @if(($case->caseNotes ?? collect())->count() > 0)
    <section class="page-break">
        <h3>Case Notes Log</h3>
        @foreach($case->caseNotes as $note)
            <div class="log-entry">
                <div class="date">{{ $note->created_at->format('F d, Y h:i A') }}</div>
                <div class="note">{{ $note->content }}</div>
                @if($note->author)
                    <div style="font-size:9px; color:#666; margin-top:2px;">— {{ $note->author->name ?? 'Staff' }}</div>
                @endif
            </div>
        @endforeach
    </section>
    @endif

    <section>
        <h3>Outcome & Recommendations</h3>
        @if($case->outcome)
            <h4>Outcome</h4>
            <p style="margin: 0 0 8px 0;">{{ $case->outcome }}</p>
        @endif
        @if($case->recommendations)
            <h4>Recommendations</h4>
            <p style="margin: 0;">{{ $case->recommendations }}</p>
        @else
            <p style="margin: 0; color: #666;">No recommendations recorded.</p>
        @endif
    </section>

    @if(in_array($case->status, ['closed', 'resolved']))
    <section>
        <h3>Closure Details</h3>
        <table class="details">
            <tr><th width="150">Closure Date</th><td>{{ $case->closed_at ? $case->closed_at->format('F d, Y') : 'N/A' }}</td></tr>
            <tr><th>Closing Type</th><td>{{ $case->closing_type ?? 'N/A' }}</td></tr>
            <tr><th>Closing Notes</th><td>{{ $case->closing_notes ?? 'N/A' }}</td></tr>
        </table>
    </section>
    @endif

    <div class="signature-area">
        <table>
            <tr>
                <td>
                    <div class="signature-line">Prepared by: {{ $case->socialWorker->name ?? 'N/A' }}</div>
                </td>
                <td>
                    <div class="signature-line">Reviewed by: ______________________</div>
                </td>
                <td>
                    <div class="signature-line">Approved by: ______________________</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>SWMS - Social Welfare Management System | Case Report | {{ $case->case_number }}</p>
        <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    </div>
</body>
</html>
