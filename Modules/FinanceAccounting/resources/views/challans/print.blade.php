{{-- Modules/FinanceAccounting/resources/views/challans/print.blade.php --}}
        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Challan - {{ $challan->challan_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 15px; }
        .grid { display: flex; gap: 12px; }
        .copy { flex: 1; border: 1px solid #000; padding: 10px; }
        .header { text-align: center; border-bottom: 1px solid #000; padding-bottom: 6px; margin-bottom: 8px; }
        .copy-badge { font-weight: bold; border: 1px solid #000; padding: 2px 6px; display: inline-block; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #000; padding: 4px 6px; text-align: left; }
        .text-end { text-align: right; }
        .meta td { border: none; padding: 2px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="no-print" style="margin-bottom: 12px;">
    <button onclick="window.print()">Print Challan</button>
</div>

<div class="grid">
    @foreach (['BANK COPY', 'COLLEGE COPY', 'STUDENT COPY'] as $copyTitle)
        <div class="copy">
            <div class="header">
                <div class="copy-badge">{{ $copyTitle }}</div>
                <div style="font-size: 13px; font-weight: bold;">COLLEGE FEE VOUCHER</div>
                <div>Challan No: <strong>{{ $challan->challan_no }}</strong></div>
            </div>

            <table class="meta">
                <tr><td>Issue Date:</td><td class="text-end">{{ $challan->issue_date->format('d-m-Y') }}</td></tr>
                <tr><td>Due Date:</td><td class="text-end"><strong>{{ $challan->due_date->format('d-m-Y') }}</strong></td></tr>
                <tr><td>Student:</td><td class="text-end"><strong>{{ $challan->enrollment?->student?->first_name }}</strong></td></tr>
                <tr><td>Reg / Roll No:</td><td class="text-end">{{ $challan->enrollment?->registration_no }} / {{ $challan->enrollment?->roll_no }}</td></tr>
                <tr><td>Program:</td><td class="text-end">{{ $challan->enrollment?->sessionProgram?->program?->title }}</td></tr>
                <tr><td>Session:</td><td class="text-end">{{ $challan->enrollment?->sessionProgram?->academicSession?->name }}</td></tr>
            </table>

            <table>
                <thead>
                <tr><th>Particulars</th><th class="text-end">Amount</th></tr>
                </thead>
                <tbody>
                @foreach ($challan->items as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
                @if ($challan->fine_amount > 0)
                    <tr>
                        <td>Fine / Arrears</td>
                        <td class="text-end">{{ number_format($challan->fine_amount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <th>Total Payable</th>
                    <th class="text-end">{{ number_format($challan->total_amount, 2) }}</th>
                </tr>
                </tbody>
            </table>

            <div style="margin-top: 35px; display: flex; justify-content: space-between;">
                <span>Depositor Sign</span>
                <span>Bank Officer Stamp</span>
            </div>
        </div>
    @endforeach
</div>
</body>
</html>