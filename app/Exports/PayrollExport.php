<?php

namespace App\Exports;

use App\Models\Payroll;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PayrollExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithColumnFormatting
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
        return Payroll::with('employee')
            ->whereDate('start_date', '>=', $this->startDate)
            ->whereDate('end_date', '<=', $this->endDate)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Payroll ID',
            'Employee Name',
            'Department',
            'Period Start',
            'Period End',
            'Days',
            'Gross Salary',
            'Deductions',
            'Net Salary',
            'Status',
            'Date Generated'
        ];
    }

    public function map($payroll): array
    {
        return [
            $payroll->id,
            $payroll->employee->last_name . ', ' . $payroll->employee->first_name,
            $payroll->employee->department ?? 'N/A',
            $payroll->start_date, // Excel will format this using columnFormats below
            $payroll->end_date,
            $payroll->total_days_worked,
            $payroll->gross_salary,
            $payroll->deductions,
            $payroll->net_salary,
            ucfirst($payroll->status),
            now()->format('M d, Y h:i A'),
        ];
    }

    /**
     * FIX: Use manual strings instead of broken constants
     */
    public function columnFormats(): array
    {
        return [
            // Custom currency format for Philippine Peso
            'G' => '"₱" #,##0.00',
            'H' => '"₱" #,##0.00',
            'I' => '"₱" #,##0.00',

            // Standard date format (e.g., Jan 01, 2026)
            'D' => 'mmm d, yyyy',
            'E' => 'mmm d, yyyy',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // 1. Header Styling (Dark Gray Background, White Text, Bold)
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '374151'], // Dark Gray
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // 2. Data Styling (Borders for all cells)
        $sheet->getStyle('A1:K' . $sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D1D5DB'], // Light Gray Borders
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // 3. Center the Days column for better readability
        $sheet->getStyle('F')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }
}
