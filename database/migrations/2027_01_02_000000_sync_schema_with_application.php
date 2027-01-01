<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Several columns the application uses were only ever added by hand on the live
 * database. Every step checks first, so this is safe to run there as well.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->addMissing('stores', [
            'is_active' => fn (Blueprint $table) => $table->integer('is_active')->default(1),
        ]);

        $this->addMissing('disbursements', [
            'is_disbursement' => fn (Blueprint $table) => $table->string('is_disbursement')->default('0'),
            'image' => fn (Blueprint $table) => $table->string('image')->nullable(),
            'comment' => fn (Blueprint $table) => $table->string('comment')->nullable(),
        ]);

        $this->addMissing('transactions', [
            'receiveable_payment' => fn (Blueprint $table) => $table->string('receiveable_payment')->nullable(),
            'card_charge' => fn (Blueprint $table) => $table->string('card_charge')->nullable(),
            'card_charge_carrier' => fn (Blueprint $table) => $table->string('card_charge_carrier')->nullable(),
        ]);

        if (! Schema::hasColumn('cards', 'charge')) {
            Schema::table('cards', function (Blueprint $table) {
                Schema::hasColumn('cards', 'percent')
                    ? $table->renameColumn('percent', 'charge')
                    : $table->string('charge')->default('0');
            });
        }

        // An older migration creates this table under a name the model does not use
        if (! Schema::hasTable('ekshop_commissions') && Schema::hasTable('ekshopcommissions')) {
            Schema::rename('ekshopcommissions', 'ekshop_commissions');
        } elseif (! Schema::hasTable('ekshop_commissions')) {
            Schema::create('ekshop_commissions', function (Blueprint $table) {
                $table->id();
                $table->string('batch_id');
                $table->string('amount');
                $table->timestamps();
            });
        }

        // The old column was NOT NULL without a default, which a new sale does not fill in
        if (Schema::hasColumn('transactions', 'is_disburse')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('is_disburse')->default('0')->change();
            });
        }
    }

    public function down(): void
    {
        // Nothing to undo: the columns may have existed before this migration.
    }

    /**
     * @param  array<string, callable(Blueprint): mixed>  $columns
     */
    private function addMissing(string $tableName, array $columns): void
    {
        foreach ($columns as $column => $definition) {
            if (! Schema::hasColumn($tableName, $column)) {
                Schema::table($tableName, fn (Blueprint $table) => $definition($table));
            }
        }
    }
};
