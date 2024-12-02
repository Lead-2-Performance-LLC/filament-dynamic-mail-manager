<?php

namespace Yebor974\FilamentDynMailManager;

use Livewire\Features\SupportTesting\Testable;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Yebor974\FilamentDynMailManager\Testing\TestsDynMailManager;

class FilamentDynMailManagerServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-dyn-mail-manager';

    public static string $viewNamespace = 'filament-dyn-mail-manager';

    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package->name(static::$name)
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->askToStarRepoOnGitHub('yebor974/filament-dyn-mail-manager');
            });

        $configFileName = $package->shortName();

        if (file_exists($package->basePath("/../config/{$configFileName}.php"))) {
            $package->hasConfigFile();
        }

        if (file_exists($package->basePath('/../database/migrations'))) {
            $package->hasMigrations($this->getMigrations());
        }

        if (file_exists($package->basePath('/../resources/lang'))) {
            $package->hasTranslations();
        }

        if (file_exists($package->basePath('/../resources/views'))) {
            $package->hasViews(static::$viewNamespace);
        }
    }

    public function packageBooted(): void
    {
        // Testing
        Testable::mixin(new TestsDynMailManager());
    }

    /**
     * @return array<string>
     */
    protected function getMigrations(): array
    {
        return [
            'create_dyn_mail_manager_mailers_table'
        ];
    }
}
