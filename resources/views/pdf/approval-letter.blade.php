<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Approval Letter</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; line-height: 1.6; padding: 40px; }
        .letterhead { text-align: center; border-bottom: 3px solid #1E3A8A; padding-bottom: 15px; margin-bottom: 30px; }
        .letterhead h1 { color: #1E3A8A; font-size: 18px; margin: 0; }
        .letterhead p { color: #666; font-size: 11px; margin: 3px 0; }
        .letterhead .republic { font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 5px; }
        .letter-date { text-align: right; margin-bottom: 25px; }
        .letter-date p { margin: 2px 0; font-size: 12px; }
        .address-block { margin-bottom: 25px; }
        .address-block p { margin: 2px 0; }
        .subject { margin-bottom: 25px; }
        .subject h2 { font-size: 14px; color: #1E3A8A; text-transform: uppercase; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .body-text { margin-bottom: 20px; }
        .body-text p { margin-bottom: 10px; text-align: justify; }
        .approval-details { background: #f0f7ff; border-left: 4px solid #1E3A8A; padding: 15px 20px; margin: 20px 0; }
        .approval-details table { width: 100%; }
        .approval-details td { padding: 4px 8px; font-size: 12px; }
        .approval-details .label { font-weight: bold; width: 150px; color: #1E3A8A; }
        .conditions { margin: 20px 0; }
        .conditions ol { padding-left: 20px; }
        .conditions li { margin-bottom: 5px; font-size: 11px; }
        .release-info { margin: 20px 0; padding: 12px 15px; background: #fffbeb; border-left: 4px solid #F59E0B; font-size: 11px; }
        .signature-block { margin-top: 50px; }
        .signature-block table { width: 100%; }
        .signature-block td { width: 50%; vertical-align: top; }
        .signature-line { margin-top: 60px; border-top: 1px solid #333; width: 220px; padding-top: 5px; font-size: 11px; }
        .cc-block { margin-top: 30px; padding-top: 10px; border-top: 1px solid #ddd; font-size: 10px; color: #666; }
        .footer { text-align: center; font-size: 8px; color: #999; margin-top: 40px; border-top: 1px solid #eee; padding-top: 8px; }
        .watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-30deg); font-size: 80px; color: rgba(30, 58, 138, 0.03); z-index: -1; }
    </style>
</head>
<body>
    <div class="watermark">APPROVED</div>

    <div class="letterhead">
        <div class="republic">Republic of the Philippines</div>
        <h1>{{ $settings['agency_name'] ?? 'Social Welfare Office' }}</h1>
        <p>{{ $settings['agency_address'] ?? '' }}</p>
        <p>Hotline: {{ $settings['agency_hotline'] ?? '' }} | Email: {{ $settings['agency_email'] ?? '' }}</p>
    </div>

    <div class="letter-date">
        <p>{{ $application->decided_at ? $application->decided_at->format('F d, Y') : now()->format('F d, Y') }}</p>
    </div>

    <div class="address-block">
        <p><strong>{{ $application->beneficiary->user->name ?? $application->beneficiary->first_name ?? 'Beneficiary' }} {{ $application->beneficiary->last_name ?? '' }}</strong></p>
        <p>{{ $application->beneficiary->address_street ?? '' }}{{ $application->beneficiary->address_street ? ',' : '' }}</p>
        <p>{{ $application->beneficiary->address_barangay ?? '' }}{{ $application->beneficiary->address_barangay ? ',' : '' }} {{ $application->beneficiary->address_city ?? '' }}</p>
        <p>{{ $application->beneficiary->address_province ?? '' }}</p>
    </div>

    <div class="subject">
        <h2>Subject: Approval of Assistance Application</h2>
    </div>

    <div class="body-text">
        <p>Dear <strong>{{ $application->beneficiary->user->name ?? $application->beneficiary->first_name ?? 'Beneficiary' }}</strong>,</p>

        <p>We are pleased to inform you that your application for assistance under the <strong>{{ $application->program->name ?? 'Social Welfare Program' }}</strong> has been <strong style="color: #16a34a;">APPROVED</strong> by this Office.</p>

        <p>After a thorough evaluation and review of your application, we have determined that you qualify for the assistance program. Please find the details of your approved application below:</p>
    </div>

    <div class="approval-details">
        <table>
            <tr><td class="label">Application No:</td><td>{{ $application->application_number }}</td></tr>
            <tr><td class="label">Program:</td><td>{{ $application->program->name ?? 'N/A' }}</td></tr>
            <tr><td class="label">Approved Amount:</td><td><strong>₱{{ number_format($application->approved_amount, 2) }}</strong></td></tr>
            <tr><td class="label">Date Approved:</td><td>{{ $application->decided_at ? $application->decided_at->format('F d, Y') : now()->format('F d, Y') }}</td></tr>
            @if($application->approval_notes)
            <tr><td class="label">Remarks:</td><td>{{ $application->approval_notes }}</td></tr>
            @endif
        </table>
    </div>

    <div class="release-info">
        <strong>Release Instructions:</strong>
        <p style="margin: 5px 0 0 0; font-size: 11px;">
            Please proceed to the Social Welfare Office at <strong>{{ $settings['agency_address'] ?? 'our office' }}</strong> to claim your assistance.
            You must present a valid government-issued ID and this approval letter (printed or digital copy).
            The release will be processed from <strong>{{ now()->format('F d, Y') }}</strong> onwards during regular office hours (8:00 AM - 5:00 PM, Monday to Friday).
        </p>
    </div>

    @if($conditions ?? $application->program->conditions ?? false)
    <div class="conditions">
        <strong>Terms and Conditions:</strong>
        <ol>
            @forelse(($conditions ?? $application->program->conditions ?? []) as $condition)
                <li>{{ $condition }}</li>
            @empty
                <li>This assistance is provided as a one-time grant for the purpose stated in your application.</li>
                <li>You must use the assistance for its intended purpose.</li>
                <li>Misrepresentation of information may result in the revocation of this approval.</li>
                <li>The Office reserves the right to conduct post-distribution monitoring.</li>
            @endforelse
        </ol>
    </div>
    @endif

    <p style="margin-top: 15px;">We congratulate you and hope that this assistance will help improve your situation. Should you have any questions or concerns, please do not hesitate to contact your assigned social worker or our office.</p>

    <p>Thank you and God bless.</p>

    <div class="signature-block">
        <table>
            <tr>
                <td>
                    <p><strong>{{ $application->approvedBy->name ?? $settings['agency_head'] ?? 'Authorized Signatory' }}</strong></p>
                    <p style="font-size: 11px; color: #666;">{{ $application->approvedBy->position ?? $settings['agency_head_title'] ?? 'Social Welfare Officer' }}</p>
                    <div class="signature-line">Signature</div>
                </td>
                <td style="text-align: right;">
                    <p style="font-size: 11px; color: #666;">Noted by:</p>
                    <p style="margin-top: 60px;"><strong>{{ $settings['agency_head'] ?? 'Department Head' }}</strong></p>
                    <p style="font-size: 11px; color: #666;">{{ $settings['agency_head_title'] ?? 'Office of the Social Welfare Officer' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="cc-block">
        <p><strong>CC:</strong></p>
        <p>{{ $settings['agency_name'] ?? 'Social Welfare Office' }} - Records Unit</p>
        <p>Office of the {{ $settings['agency_head_title'] ?? 'Social Welfare Officer' }}</p>
        <p>Beneficiary Profile - Case File</p>
    </div>

    <div class="footer">
        <p>SWMS - Social Welfare Management System | This is a system-generated document.</p>
        <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    </div>
</body>
</html>
