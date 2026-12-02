<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sutta_cards', function (Blueprint $table) {
            $table->id();
            $table->string('sutta_name');
            $table->string('collection');
            $table->date('shown_on')->nullable();
            $table->string('aloud_line');
            $table->string('tradition');
            $table->boolean('read_aloud')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sutta_cards');
    }
};
