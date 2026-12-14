<?php

namespace App\Providers;

use App\Providers\RegisterService\RegisterAuthService;
use App\Providers\RegisterService\RegisterMasterService;
use App\Providers\RegisterService\RegisterSystemService;
use App\Providers\RegisterService\RegisterTransactionService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\PostgresGrammar;
use Illuminate\Database\Schema\Grammars\SQLiteGrammar;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Fluent;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(RegisterAuthService::class);
        $this->app->register(RegisterMasterService::class);
        $this->app->register(RegisterTransactionService::class);
        $this->app->register(RegisterSystemService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.kawankrs');
        Paginator::defaultSimpleView('vendor.pagination.kawankrs');

        Blueprint::macro('epochTimestamps', function () {
            /** @var Blueprint $this */
            $this->integer('created_at')->nullable();
            $this->integer('updated_at')->nullable();
        });

        Blueprint::macro('epochSoftDeletes', function () {
            /** @var Blueprint $this */
            $this->integer('deleted_at')->nullable();
        });

        Blueprint::macro('userFootprints', function () {
            /** @var Blueprint $this */
            $this->integer('created_by')->nullable();
            $this->integer('updated_by')->nullable();
            $this->integer('deleted_by')->nullable();
        });

        Blueprint::macro('uniqueSoftDelete', function (string|array $columns) {
            /** @var Blueprint $this */
            $table = $this->getTable();
            $columnsArray = (array) $columns;

            $columnStringForName = implode('_', $columnsArray);
            $indexName = "{$table}_{$columnStringForName}_unique_active";
            $columnStringForSql = implode(', ', $columnsArray);

            return $this->addCommand('uniqueSoftDelete', compact('indexName', 'table', 'columnStringForSql'));
        });

        $compileUniqueSoftDelete = function (Blueprint $blueprint, Fluent $command): string {
            return "CREATE UNIQUE INDEX {$command->indexName} ON {$command->table} ({$command->columnStringForSql}) WHERE deleted_at IS NULL";
        };

        PostgresGrammar::macro('compileUniqueSoftDelete', $compileUniqueSoftDelete);
        SQLiteGrammar::macro('compileUniqueSoftDelete', $compileUniqueSoftDelete);
    }
}
