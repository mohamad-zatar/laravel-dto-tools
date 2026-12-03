<?php

declare(strict_types=1);

namespace MohamadZatar\DataObjects\Providers;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Foundation\Events\PublishingStubs;
use Illuminate\Support\ServiceProvider;
use MohamadZatar\DataObjects\Console\Commands\DataTransferObjectMakeCommand;
use MohamadZatar\DataObjects\Contracts\HydratorContract;
use MohamadZatar\DataObjects\Hydrator\Hydrate;

final class PackageServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string,class-string>
     */
    public array $bindings = [
        HydratorContract::class => Hydrate::class,
    ];

    /**
     * @return void
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands(
                commands: [
                    DataTransferObjectMakeCommand::class,
                ],
            );

            $this->publishes(
                paths: [
                    $this->stubPath() => $this->app->basePath('stubs/dto.stub'),
                ],
                groups: 'dto-stubs',
            );

            $this->app->make(Dispatcher::class)->listen(
                PublishingStubs::class,
                fn (PublishingStubs $event) => $event->add($this->stubPath(), 'dto.stub'),
            );
        }
    }

    /**
     * The path to the package's DTO stub.
     *
     * @return string
     */
    private function stubPath(): string
    {
        return dirname(__DIR__, 2) . '/stubs/dto.stub';
    }
}
