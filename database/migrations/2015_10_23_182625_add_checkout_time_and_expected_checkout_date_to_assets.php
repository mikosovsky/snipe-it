<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCheckoutTimeAndExpectedCheckoutDateToAssets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            //
            $answer = $table->dateTime('last_checkout')->nullable();
            $table->date('expected_checkin')->nullable();
        });
        DB::statement('UPDATE '.DB::getTablePrefix().'assets SET last_checkout=(SELECT MAX(created_at) FROM '.DB::getTablePrefix().'asset_logs WHERE '.DB::getTablePrefix().'asset_logs.id='.DB::getTablePrefix()."assets.id AND action_type='checkout') WHERE assigned_to IS NOT NULL");
        DB::table('assets')
            ->whereNotNull('assigned_to')
            ->update(['expected_checkin' => $this->latestExpectedCheckinExpression()]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            //
            $table->dropColumn('last_checkout');
            $table->dropColumn('expected_checkin');
        });
    }

    private function latestExpectedCheckinExpression(): Expression
    {
        $assetsTable = DB::getTablePrefix().'assets';
        $assetLogsTable = DB::getTablePrefix().'asset_logs';
        $whereClause = $assetLogsTable.'.id='.$assetsTable.".id AND action_type='checkout'";

        if (DB::getDriverName() === 'sqlsrv') {
            return DB::raw('(SELECT TOP 1 expected_checkin FROM '.$assetLogsTable.' WHERE '.$whereClause.' ORDER BY id DESC)');
        }

        return DB::raw('(SELECT expected_checkin FROM '.$assetLogsTable.' WHERE '.$whereClause.' ORDER BY id DESC LIMIT 1)');
    }
}
