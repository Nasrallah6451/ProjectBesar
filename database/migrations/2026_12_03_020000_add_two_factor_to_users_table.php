<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'two_factor_enabled')) {
                if (Schema::hasColumn('users', 'role')) {
                    $table->boolean('two_factor_enabled')->default(true)->after('role');
                } else {
                    $table->boolean('two_factor_enabled')->default(true);
                }
            }

            if (! Schema::hasColumn('users', 'two_factor_code')) {
                $table->string('two_factor_code', 10)->nullable();
            }

            if (! Schema::hasColumn('users', 'two_factor_expires_at')) {
                $table->timestamp('two_factor_expires_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('users', 'two_factor_expires_at') ? 'two_factor_expires_at' : null,
                Schema::hasColumn('users', 'two_factor_code') ? 'two_factor_code' : null,
                Schema::hasColumn('users', 'two_factor_enabled') ? 'two_factor_enabled' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};