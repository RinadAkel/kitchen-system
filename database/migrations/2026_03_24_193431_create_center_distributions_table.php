<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('center_distributions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('center');
            $table->string('item');
            $table->decimal('quantity', 10, 2);
            $table->string('size')->nullable();
            $table->string('organization')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('center_distributions');
    }
};