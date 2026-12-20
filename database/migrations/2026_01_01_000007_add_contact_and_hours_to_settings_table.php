<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('email', 255)->nullable()->default('halo@lensastudio.com')->after('logo');
            $table->text('address')->nullable()->after('email');
            $table->string('hours_monday', 100)->nullable()->default('Tutup (Maintenance Studio)')->after('address');
            $table->string('hours_weekday', 100)->nullable()->default('09.00 – 18.00 WIB')->after('hours_monday');
            $table->string('hours_weekend', 100)->nullable()->default('08.00 – 19.00 WIB')->after('hours_weekday');
        });

        // Isi nilai default pada baris settings yang sudah ada (TEXT tidak memakai default literal di semua versi MySQL)
        DB::table('settings')->whereNull('address')->update([
            'address' => 'Jl. Kemang Timur No. 28, Mampang Prapatan, Jakarta Selatan 12730',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'address',
                'hours_monday',
                'hours_weekday',
                'hours_weekend',
            ]);
        });
    }
};
