<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('quota_total')->default(0);
            $table->unsignedInteger('quota_used')->default(0);
            $table->string('criteria')->nullable();
            $table->string('major')->nullable(); // contoh: 'Multimedia', 'TKJ'
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('partners');
    }
};
