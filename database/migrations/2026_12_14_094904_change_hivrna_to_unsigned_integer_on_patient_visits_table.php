<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La carica virale (copie/mL) può arrivare a milioni: il tinyint (max 127) rifiutava i valori reali.
     */
    public function up(): void
    {
        Schema::table('patient_visits', function (Blueprint $table) {
            $table->unsignedInteger('HIVRNA')->nullable()->comment('Valore della carica virale (HIV-RNA) in copie/mL')->change();
        });
    }

    public function down(): void
    {
        Schema::table('patient_visits', function (Blueprint $table) {
            $table->tinyInteger('HIVRNA')->nullable()->comment('Valore della carica virale (HIV-RNA) in copie/mL')->change();
        });
    }
};
