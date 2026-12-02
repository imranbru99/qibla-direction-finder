<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qibla_fixes', function (Blueprint $table) {
            $table->id();
            $table->string('place_name');
            $table->string('bearing');
            $table->date('fixed_on')->nullable();
            $table->string('method_name');
            $table->boolean('confirmed')->default(false);
            $table->string('city_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qibla_fixes');
    }
};
