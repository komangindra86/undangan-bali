<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            // Only custom orders offer it; the admin turns it on in the order form.
            $table->boolean('rsvp_enabled')->default(false)->after('monitor_token');
        });

        Schema::create('invitation_rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            // Made by the guest's own browser, so the same guest can change the answer instead of adding another.
            $table->string('guest_key', 40);
            $table->string('guest_name', 60);
            $table->string('attendance', 10);
            $table->unsignedTinyInteger('party_size')->default(0);
            $table->string('message', 500)->nullable();
            // Set when the couple takes the message off the invitation; the answer itself still counts.
            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();

            $table->unique(['invitation_id', 'guest_key']);
            $table->index(['invitation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_rsvps');
        Schema::table('invitations', fn (Blueprint $table) => $table->dropColumn('rsvp_enabled'));
    }
};
