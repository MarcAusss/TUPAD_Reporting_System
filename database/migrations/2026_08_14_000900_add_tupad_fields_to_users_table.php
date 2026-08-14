<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('office_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('role_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('province_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('district_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('lgu_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->string('first_name', 100)->nullable();
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();

            $table->string('position', 150)->nullable();

            $table->string('username', 100)
                ->nullable()
                ->unique();

            $table->string('status', 20)
                ->default('active')
                ->index();

            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->softDeletes();

            $table->index([
                'role_id',
                'status',
            ]);

            $table->index([
                'province_id',
                'district_id',
                'lgu_id',
            ]);

            $table->index([
                'last_name',
                'first_name',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex([
                'role_id',
                'status',
            ]);

            $table->dropIndex([
                'province_id',
                'district_id',
                'lgu_id',
            ]);

            $table->dropIndex([
                'last_name',
                'first_name',
            ]);

            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');

            $table->dropConstrainedForeignId('office_id');
            $table->dropConstrainedForeignId('role_id');
            $table->dropConstrainedForeignId('province_id');
            $table->dropConstrainedForeignId('district_id');
            $table->dropConstrainedForeignId('lgu_id');

            $table->dropUnique([
                'username',
            ]);

            $table->dropColumn([
                'first_name',
                'middle_name',
                'last_name',
                'position',
                'username',
                'status',
                'last_login_at',
                'last_login_ip',
            ]);

            $table->dropSoftDeletes();
        });
    }
};