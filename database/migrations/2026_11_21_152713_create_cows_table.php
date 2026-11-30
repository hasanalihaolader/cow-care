<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cows', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->string('name');
            $table->string('gender', 10)->default('female');
            $table->string('breed', 30);
            $table->string('color')->nullable();
            $table->date('birth_date');
            $table->decimal('current_weight', 7, 1);
            $table->string('source', 12)->default('born');
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 14, 2)->nullable();
            $table->foreignId('dam_id')->nullable()->constrained('cows')->nullOnDelete();
            $table->foreignId('sire_id')->nullable()->constrained('cows')->nullOnDelete();
            $table->decimal('dam_milk_avg', 5, 1)->nullable();
            $table->decimal('sire_milk_avg', 5, 1)->nullable();
            $table->string('status', 10)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cows');
    }
};
