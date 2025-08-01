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
        Schema::create('employee_quarters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_quarter_id')->constrained()->onDelete('cascade');
            $table->decimal('personal_score', 3, 1)->default(0);
            $table->decimal('leadership_bonus', 10, 2)->default(0);
            $table->decimal('sales_commission', 10, 2)->default(0);
            $table->decimal('bonus_multiplier', 3, 1)->default(0);
            $table->decimal('bonus_percentage', 5, 2)->default(0);
            $table->decimal('quarterly_bonus', 10, 2)->default(0);
            $table->timestamps();
            
            $table->unique(['user_id', 'company_quarter_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_quarters');
    }
};
