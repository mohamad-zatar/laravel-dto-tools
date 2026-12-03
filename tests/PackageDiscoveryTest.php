<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;
use MohamadZatar\DataObjects\Facades\Hydrator;
use MohamadZatar\DataObjects\Providers\PackageServiceProvider;

beforeEach(function () {
    $this->files = new Filesystem();
    $this->basePath = sys_get_temp_dir() . '/laravel-dto-tools-discovery-' . uniqid();
    $this->files->ensureDirectoryExists("{$this->basePath}/vendor/composer");

    $composer = json_decode(
        json: $this->files->get(__DIR__ . '/../composer.json'),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    $this->files->put(
        "{$this->basePath}/vendor/composer/installed.json",
        json_encode(['packages' => [$composer]], JSON_THROW_ON_ERROR),
    );

    $this->manifest = new PackageManifest(
        files: $this->files,
        basePath: $this->basePath,
        manifestPath: "{$this->basePath}/packages.php",
    );
});

afterEach(function () {
    $this->files->deleteDirectory($this->basePath);
});

it('registers the service provider through package discovery', function () {
    expect($this->manifest->providers())->toBe([PackageServiceProvider::class]);
});

it('registers the Hydrator alias through package discovery', function () {
    expect($this->manifest->aliases())->toBe(['Hydrator' => Hydrator::class]);
});
