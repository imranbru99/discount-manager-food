<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0135_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->date('hired_on')->nullable();
            $table->boolean('active_crew')->default(false);
            $table->boolean('overtime_ok')->default(false);
            $table->string('badge_code');
            $table->text('crew_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0135_crew');
    }
};
