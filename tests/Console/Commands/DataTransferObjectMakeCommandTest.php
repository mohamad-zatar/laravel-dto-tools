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

it('does not overwrite an existing DTO without the force option', function () {
    $this->artisan(DataTransferObjectMakeCommand::class, ['name' => 'Test'])->assertSuccessful();
    File::put(app_path('DataObjects/Test.php'), '<?php // edited by hand');

    $this->artisan(DataTransferObjectMakeCommand::class, ['name' => 'Test'])
        ->expectsOutputToContain('already exists');

    expect(File::get(app_path('DataObjects/Test.php')))->toBe('<?php // edited by hand');
});

it('overwrites an existing DTO with the force option', function () {
    $this->artisan(DataTransferObjectMakeCommand::class, ['name' => 'Test'])->assertSuccessful();
    File::put(app_path('DataObjects/Test.php'), '<?php // edited by hand');

    $this->artisan(DataTransferObjectMakeCommand::class, ['name' => 'Test', '--force' => true])
        ->assertSuccessful();

    expect(File::get(app_path('DataObjects/Test.php')))
        ->toContain('final readonly class Test implements DataObjectContract');
});
