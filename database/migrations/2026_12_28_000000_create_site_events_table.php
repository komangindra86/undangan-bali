<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_events', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('action', 20);
            $table->string('page', 40);
            // Empty rather than null, so the unique key also covers rows without a template.
            $table->string('template', 80)->default('');
            $table->unsignedInteger('total')->default(0);

            $table->unique(['date', 'action', 'page', 'template']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_events');
    }
};
