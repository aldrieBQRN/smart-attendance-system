<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
        .footer { margin-top: 50px; font-size: 12px; text-align: center; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>OFFICIAL PAYSLIP</h1>
        <p>Period: {{ $payroll->start_date->format('M d, Y') }} - {{ $payroll->end_date->format('M d, Y') }}</p>
    </div>

    <div class="section">
        <p><strong>Employee Name:</strong> {{ $payroll->employee->first_name }} {{ $payroll->employee->last_name }}</p>
        <p><strong>Employee ID:</strong> {{ $payroll->employee->employee_code }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Days Worked ({{ $payroll->total_days_worked }} days)</td>
                <td>₱{{ number_format($payroll->gross_salary, 2) }}</td>
            </tr>
            <tr>
                <td>Total Deductions (Tax & SSS)</td>
                <td style="color: red;">- ₱{{ number_format($payroll->deductions, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>NET SALARY</td>
                <td>₱{{ number_format($payroll->net_salary, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Generated on {{ now()->format('M d, Y h:i A') }}</p>
        <p>This is a system-generated document and does not require a signature.</p>
    </div>
</body>
</html>