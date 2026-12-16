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
            $table->dropUnique(['email']);
            $table->dropColumn([
                'name',
                'email',
                'email_verified_at',
                'password',
                'remember_token',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('account_id')
                ->after('id')
                ->unique()
                ->constrained('accounts')
                ->cascadeOnDelete();
            $table->string('nama')->after('account_id');
            $table->string('pekerjaan')->nullable()->after('nama');
            $table->string('no_telepon', 20)->nullable()->after('pekerjaan');
            $table->string('institusi')->nullable()->after('no_telepon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
            $table->dropUnique(['account_id']);
            $table->dropColumn([
                'account_id',
                'nama',
                'pekerjaan',
                'no_telepon',
                'institusi',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('email')->unique()->after('name');
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->string('password')->after('email_verified_at');
            $table->rememberToken();
        });
    }
};
