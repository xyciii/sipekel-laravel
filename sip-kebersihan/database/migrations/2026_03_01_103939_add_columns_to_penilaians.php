<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('penilaians', function (Blueprint $table) {
        if (!Schema::hasColumn('penilaians', 'foto_bukti')) {
            $table->string('foto_bukti')->nullable()->after('skor_total');
        }
        if (!Schema::hasColumn('penilaians', 'catatan')) {
            $table->text('catatan')->nullable()->after('foto_bukti');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            //
        });
    }
};
