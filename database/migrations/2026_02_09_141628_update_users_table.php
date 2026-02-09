<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //Dinnhi ang pag add us columns sa data
                $table->string('username')->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_login')->nullable();

            //Remove unwanted columns from original table
                $table->dropColumn('email_verified_at');
                $table->dropColumn('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username', 'is_active', 'last_login');
            //add utro ang mga na drop nga columns kung kinahanglan
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });
    }
};
