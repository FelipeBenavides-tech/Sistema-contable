<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios', function (Blueprint $table) {
            // Porcentaje propio del servicio. Vacío = se usa la comisión del barbero.
            $table->decimal('comision_porcentaje', 5, 2)->nullable()->after('precio');
        });

        Schema::table('venta_items', function (Blueprint $table) {
            // Porcentaje que se aplicó al vender, para que cambiarlo luego no altere ventas pasadas
            $table->decimal('comision_porcentaje', 5, 2)->nullable()->after('subtotal');
        });
    }

    public function down(): void
    {
        Schema::table('venta_items', function (Blueprint $table) {
            $table->dropColumn('comision_porcentaje');
        });

        Schema::table('servicios', function (Blueprint $table) {
            $table->dropColumn('comision_porcentaje');
        });
    }
};
