<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNettDrcAndGrossReplacementCostToAssetsTable extends Migration
{
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->decimal('NETT_DRC_KEs', 15, 2)->nullable()->after('cost'); // Add after cost column
            $table->decimal('Gross_Replacement_Cost_KEs', 15, 2)->nullable()->after('NETT_DRC_KEs');
        });
    }

    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('NETT_DRC_KEs');
            $table->dropColumn('Gross_Replacement_Cost_KEs');
        });
    }
}