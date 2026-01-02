<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();

            // The date range this payroll covers (e.g., Jan 1 - Jan 15)
            $table->date('start_date');
            $table->date('end_date');

            // The Breakdown
            $table->integer('total_days_worked')->default(0);
            $table->decimal('gross_salary', 10, 2); // Salary before deductions
            $table->decimal('deductions', 10, 2)->default(0); // SSS, Tax, Late penalties
            $table->decimal('allowances', 10, 2)->default(0); // Rice, Transpo

            // The Final Amount
            $table->decimal('net_salary', 10, 2); // The actual money they get

            $table->string('status')->default('pending'); // pending, paid, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
