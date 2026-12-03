<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use MohamadZatar\DataObjects\Console\Commands\DataTransferObjectMakeCommand;

afterEach(function () {
    File::deleteDirectory(app_path('DataObjects'));
});

it('can run the command successfully', function () {
    $this
        ->artisan(DataTransferObjectMakeCommand::class, ['name' => 'Test'])
        ->assertSuccessful();
});

it('create the data transfer object when called', function (string $class) {
    $this->artisan(
        DataTransferObjectMakeCommand::class,
        ['name' => $class],
    )->assertSuccessful();

    expect(File::exists(app_path("DataObjects/$class.php")))->toBeTrue();
})->with('classes');

it('generates a final readonly class that implements the contract', function (string $class) {
    $this->artisan(
        DataTransferObjectMakeCommand::class,
        ['name' => $class],
    )->assertSuccessful();

    expect(File::get(app_path("DataObjects/$class.php")))
        ->toContain('namespace App\DataObjects;')
        ->toContain("final readonly class {$class} implements DataObjectContract")
        ->toContain('use MohamadZatar\DataObjects\Contracts\DataObjectContract;')
        ->toContain('public function toArray(): array');
})->with('classes');
