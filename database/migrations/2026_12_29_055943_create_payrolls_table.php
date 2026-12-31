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
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('locked_by')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('month');
            $table->integer('year');
            $table->integer('overtime_hours')->default(0);
            $table->decimal('overtime_rate', 15, 2)->default(0);
            $table->integer('absence_days')->default(0);
            $table->decimal('absence_deduction', 15, 2)->default(0);
            $table->decimal('net_salary', 15, 2)->default(0);
            $table->enum('status', ['DRAFT', 'ANOMALI_TERDETEKSI', 'FINAL'])->default('DRAFT');
            $table->dateTime('locked_at')->nullable();
            $table->dateTime('finalized_at')->nullable();
            $table->timestamps();

            //Constraint anti-duplikat sesuai ERD
            $table->unique(['employee_id', 'month', 'year']);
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
