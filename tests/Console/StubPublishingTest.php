<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use MohamadZatar\DataObjects\Console\Commands\DataTransferObjectMakeCommand;

afterEach(function () {
    File::deleteDirectory(base_path('stubs'));
    File::deleteDirectory(app_path('DataObjects'));
});

it('publishes the DTO stub with vendor:publish', function () {
    $this->artisan('vendor:publish', ['--tag' => 'dto-stubs'])->assertSuccessful();

    expect(File::get(base_path('stubs/dto.stub')))
        ->toBe(File::get(__DIR__ . '/../../stubs/dto.stub'));
});

it('includes the DTO stub when running stub:publish', function () {
    $this->artisan('stub:publish')->assertSuccessful();

    expect(File::get(base_path('stubs/dto.stub')))
        ->toBe(File::get(__DIR__ . '/../../stubs/dto.stub'));
});

it('generates DTOs from the published stub when one exists', function () {
    File::ensureDirectoryExists(base_path('stubs'));
    File::put(
        base_path('stubs/dto.stub'),
        "<?php\n\nnamespace {{ namespace }};\n\n// customised stub\nfinal class {{ class }}\n{\n}\n",
    );

    $this->artisan(DataTransferObjectMakeCommand::class, ['name' => 'Custom'])->assertSuccessful();

    expect(File::get(app_path('DataObjects/Custom.php')))
        ->toContain('// customised stub')
        ->toContain('final class Custom');
});
