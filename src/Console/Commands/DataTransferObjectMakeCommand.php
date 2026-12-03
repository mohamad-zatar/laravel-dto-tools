<?php

declare(strict_types=1);

namespace MohamadZatar\DataObjects\Console\Commands;

use Illuminate\Console\GeneratorCommand;

final class DataTransferObjectMakeCommand extends GeneratorCommand
{
    protected $signature = 'make:dto {name : The DTO Name}';

    protected $description = 'Create a new DTO';

    protected $type = 'Data Transfer Object';

    /**
     * Get the path to the stub file.
     *
     * @return string
     */
    protected function getStub(): string
    {
        return __DIR__ . '/../../../stubs/dto.stub';
    }

    /**
     * Get the default namespace for the DTO class.
     *
     * @param string $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace): string
    {
        return "{$rootNamespace}\\DataObjects";
    }
}
