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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // -- Identity --
            // Unique Employee ID (e.g., EMP-001). Indexed for fast searching.
            $table->string('employee_code')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique()->nullable(); // Nullable because some staff might not have email

            // -- Personal Info --
            $table->date('date_of_birth')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('address')->nullable();

            // -- Job Details --
            // Storing department as a string for now to keep it simple.
            // Later we can refactor this to a foreign key (department_id).
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->date('date_hired');
            $table->enum('employment_status', ['regular', 'probationary', 'contractual'])->default('probationary');

            // -- Financials --
            // Always use Decimal for money, never Float/Double (precision issues)
            $table->decimal('basic_salary', 10, 2)->default(0);

            // -- System Fields --
            $table->timestamps(); // Created_at and Updated_at
            $table->softDeletes(); // Allows you to "restore" accidentally deleted employees
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
