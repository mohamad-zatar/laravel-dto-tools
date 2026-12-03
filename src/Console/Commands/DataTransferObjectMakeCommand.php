<?php

declare(strict_types=1);

namespace MohamadZatar\DataObjects\Console\Commands;

use Illuminate\Console\GeneratorCommand;

final class DataTransferObjectMakeCommand extends GeneratorCommand
{
    protected $signature = 'make:dto
                    {name : The DTO Name}
                    {--f|force : Create the class even if the DTO already exists}';

    protected $description = 'Create a new DTO';

    protected $type = 'Data Transfer Object';

    /**
     * Get the path to the stub file, preferring a published copy in the application's stubs directory.
     *
     * @return string
     */
    protected function getStub(): string
    {
        $publishedStub = $this->laravel->basePath('stubs/dto.stub');

        return file_exists($publishedStub)
            ? $publishedStub
            : __DIR__ . '/../../../stubs/dto.stub';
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
