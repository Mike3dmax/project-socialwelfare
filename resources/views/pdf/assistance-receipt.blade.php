<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assistance Receipt</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #1E3A8A; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #1E3A8A; font-size: 20px; margin: 0; }
        .header p { color: #666; font-size: 11px; margin: 3px 0; }
        .receipt-info { margin-bottom: 20px; }
        .receipt-info table { width: 100%; }
        .receipt-info td { padding: 3px 5px; }
        .receipt-info .label { font-weight: bold; width: 150px; }
        .beneficiary-info, .distribution-info { margin-bottom: 20px; }
        .beneficiary-info h3, .distribution-info h3 { background: #1E3A8A; color: white; padding: 5px 10px; font-size: 13px; margin: 0 0 10px 0; }
        table.details { width: 100%; border-collapse: collapse; }
        table.details th, table.details td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        table.details th { background: #f5f5f5; font-size: 11px; }
        .signature-area { margin-top: 40px; }
        .signature-area table { width: 100%; }
        .signature-area td { width: 50%; text-align: center; }
        .qr-code { text-align: center; margin-top: 20px; }
        .footer { text-align: center; font-size: 9px; color: #999; margin-top: 30px; border-top: 1px solid #ddd; padding-top: 10px; }
        .watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-30deg); font-size: 80px; color: rgba(30, 58, 138, 0.05); z-index: -1; }
    </style>
</head>
<body>
    <div class="watermark">SWMS</div>
    <div class="header">
        <h1>{{ $settings['agency_name'] ?? 'Social Welfare Office' }}</h1>
        <p>{{ $settings['agency_address'] ?? '' }}</p>
        <p>Hotline: {{ $settings['agency_hotline'] ?? '' }} | Email: {{ $settings['agency_email'] ?? '' }}</p>
        <h2 style="margin-top:10px; color:#1E3A8A;">OFFICIAL RECEIPT OF ASSISTANCE</h2>
    </div>

    <div class="receipt-info">
        <table>
            <tr><td class="label">Receipt No:</td><td>{{ $distribution->receipt_number }}</td></tr>
            <tr><td class="label">Date Released:</td><td>{{ $distribution->release_date->format('F d, Y') }}</td></tr>
            <tr><td class="label">Reference No:</td><td>{{ $distribution->reference_number ?? 'N/A' }}</td></tr>
            <tr><td class="label">Distribution Method:</td><td>{{ $distribution->distribution_method }}</td></tr>
        </table>
    </div>

    <div class="beneficiary-info">
        <h3>BENEFICIARY INFORMATION</h3>
        <table class="details">
            <tr><th>Name</th><td>{{ $distribution->application->beneficiary->user->name ?? 'N/A' }}</td></tr>
            <tr><th>Address</th><td>{{ $distribution->application->beneficiary->address_street ?? '' }}, {{ $distribution->application->beneficiary->address_barangay ?? '' }}</td></tr>
            <tr><th>Category</th><td>{{ $distribution->application->beneficiary->beneficiary_category ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <div class="distribution-info">
        <h3>ASSISTANCE DETAILS</h3>
        <table class="details">
            <tr><th>Program</th><td>{{ $distribution->application->program->name ?? 'N/A' }}</td></tr>
            @if($distribution->amount > 0)
            <tr><th>Amount</th><td>₱{{ number_format($distribution->amount, 2) }}</td></tr>
            @endif
            @if($distribution->items_distributed)
            <tr><th>Items</th><td>{{ $distribution->items_distributed }}</td></tr>
            @endif
            <tr><th>Released By</th><td>{{ $distribution->releasedBy->name ?? 'N/A' }}</td></tr>
            <tr><th>Notes</th><td>{{ $distribution->notes ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <div class="signature-area">
        <table>
            <tr>
                <td>
                    <div style="border-top:1px solid #333; width:200px; margin: 0 auto; padding-top:5px;">
                        <p style="font-size:11px;">Beneficiary Signature</p>
                    </div>
                </td>
                <td>
                    <div style="border-top:1px solid #333; width:200px; margin: 0 auto; padding-top:5px;">
                        <p style="font-size:11px;">Releasing Officer</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="qr-code">
        <p style="font-size:10px; color:#666;">Verify this receipt at: {{ url('/verify-receipt/' . $distribution->receipt_number) }}</p>
    </div>

    <div class="footer">
        <p>This is a system-generated receipt. Valid without signature. | SWMS - Social Welfare Management System</p>
        <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    </div>
</body>
</html>
