<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('account_type')->nullable()->after('email');
        });

        // existing data: brand owners are sellers, everyone else is a buyer
        $sellerIds = DB::table('brands')->pluck('user_id')->all();
        if (! empty($sellerIds)) {
            DB::table('users')->whereIn('id', $sellerIds)->update(['account_type' => 'seller']);
        }
        DB::table('users')->whereNull('account_type')->update(['account_type' => 'buyer']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('account_type');
        });
    }
};