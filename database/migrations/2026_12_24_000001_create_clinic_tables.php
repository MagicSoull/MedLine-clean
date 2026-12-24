<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('surname')->default('');
            $table->string('patronymic')->nullable();
            $table->string('phone')->default('');
            $table->string('login')->nullable()->unique();
            $table->string('role')->default('patient');
        });
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('specialization');
            $table->string('doctor');
            $table->dateTime('starts_at')->index();
            $table->text('reason');
            $table->string('payment');
            $table->string('status')->default('new');
            $table->timestamps();
        });
        // A cancelled visit releases the slot; other statuses keep it occupied.
        \Illuminate\Support\Facades\DB::statement("CREATE UNIQUE INDEX appointments_busy_slot ON appointments (doctor, starts_at) WHERE status <> 'cancelled'");
    }
    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['login']);
            $table->dropColumn(['surname', 'patronymic', 'phone', 'login', 'role']);
        });
    }
};
