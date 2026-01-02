<?php

namespace App\Exports;

use App\Models\Payroll;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayrollExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        // Fetch payrolls within the selected date range
        return Payroll::with('employee')
            ->whereBetween('start_date', [$this->startDate, $this->endDate])
            ->get();
    }

    public function headings(): array
    {
        return ['Employee Name', 'Period Start', 'Period End', 'Days Worked', 'Gross Salary', 'Net Salary'];
    }

    public function map($payroll): array
    {
        return [
            $payroll->employee->last_name . ', ' . $payroll->employee->first_name,
            $payroll->start_date->format('Y-m-d'),
            $payroll->end_date->format('Y-m-d'),
            $payroll->total_days_worked,
            $payroll->gross_salary,
            $payroll->net_salary,
        ];
    }
}
