<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service', function (Blueprint $table) {
            $table->string('jenis_paket', 20)->nullable();
            $table->unsignedInteger('estimasi_menit')->nullable();
        });

        Schema::table('mesins', function (Blueprint $table) {
            $table->string('jenis_mesin', 20)->nullable();
            $table->decimal('kapasitas_kg', 8, 2)->nullable();
            $table->string('status_operasional', 25)->nullable();
        });

        Schema::table('customer', function (Blueprint $table) {
            $table->text('catatan_penanganan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customer', function (Blueprint $table) {
            $table->dropColumn('catatan_penanganan');
        });

        Schema::table('mesins', function (Blueprint $table) {
            $table->dropColumn(['jenis_mesin', 'kapasitas_kg', 'status_operasional']);
        });

        Schema::table('service', function (Blueprint $table) {
            $table->dropColumn(['jenis_paket', 'estimasi_menit']);
        });
    }
};
