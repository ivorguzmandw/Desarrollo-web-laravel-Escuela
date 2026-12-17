<?php

declare(strict_types=1);

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Database\Events\QueryExecuted;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        // esto permite registrar un listener para escuchar las consultas SQL ejecutadas por la aplicación. Esto es útil para depuración y monitoreo del rendimiento de la base de datos durante el desarrollo. Cuando la aplicación está en el entorno local (app()->isLocal()), se registra un listener que captura cada consulta SQL ejecutada y registra información relevante, como la consulta SQL, los valores de enlace (bindings) y el tiempo de ejecución en milisegundos (tiempo_ms). Esta información se envía al registro de depuración (logger()->debug()) para su análisis posterior.POR MEDIO DE:                  (powershell -NoProfile -Command "Get-Content '.\storage\logs\laravel.log' -Wait -Tail 20")  EN POWER SHELL SE PUEDE VER EN TIEMPO REAL LAS CONSULTAS SQL QUE SE ESTAN EJECUTANDO EN LA APLICACION LARAVEL.
        if (app()->isLocal()) {
            DB::listen(function (QueryExecuted $query): void {
                logger()->debug('Consulta SQL', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'tiempo_ms' => $query->time,
                ]);
            });
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
