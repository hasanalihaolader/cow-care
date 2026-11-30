<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weight_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cow_id')->constrained()->cascadeOnDelete();
            $table->decimal('weight', 7, 1);
            $table->date('date');
            $table->timestamps();

            $table->index(['cow_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weight_records');
    }
};
