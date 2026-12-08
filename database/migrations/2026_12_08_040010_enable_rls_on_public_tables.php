<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** @var list<string> */
    private array $tables = [
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'migrations',
        'users',
        'password_reset_tokens',
        'permissions',
        'roles',
        'model_has_permissions',
        'model_has_roles',
        'role_has_permissions',
        'media',
        'user_addresses',
        'categories',
        'products',
        'cart_items',
        'orders',
        'order_items',
        'order_payments',
        'order_shipments',
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach ($this->tables as $table) {
            DB::statement(<<<SQL
                DO $$
                BEGIN
                    IF to_regclass('public.{$table}') IS NOT NULL THEN
                        EXECUTE 'ALTER TABLE public.{$table} ENABLE ROW LEVEL SECURITY';
                    END IF;
                END
                $$;
            SQL);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach ($this->tables as $table) {
            DB::statement(<<<SQL
                DO $$
                BEGIN
                    IF to_regclass('public.{$table}') IS NOT NULL THEN
                        EXECUTE 'ALTER TABLE public.{$table} DISABLE ROW LEVEL SECURITY';
                    END IF;
                END
                $$;
            SQL);
        }
    }
};
