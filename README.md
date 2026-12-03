# Laravel DTO Tools

This package provides a comprehensive set of tools designed to simplify working with Data Transfer Objects (DTOs).
It features an artisan command for generating DTOs and includes a facade to facilitate their hydration.


## Requirements

- PHP 8.3 or higher
- Laravel 12 or 13

## Installation

```bash
composer require mohamad-zatar/laravel-dto-tools
```

## Usage

To generate a new DTO all you need to do is run the following artisan command:

```bash
php artisan make:dto MyDto
```

This will generate the following class: `app/DataObjects/MyDto.php`. The class is `final readonly`, so you do not
have to declare each property as readonly, and it implements a `DataObjectContract` which enforces a `toArray` method
so that you can easily cast your DTOs to arrays.

If the file already exists, the command stops so it does not overwrite your changes. Pass `--force` (or `-f`) to
overwrite it:

```bash
php artisan make:dto MyDto --force
```

### Customising the stub

To change the class that `make:dto` generates, publish the stub to `stubs/dto.stub` in your application:

```bash
php artisan vendor:publish --tag=dto-stubs
```

The stub is also published when you run Laravel's `php artisan stub:publish`. Once `stubs/dto.stub` exists,
`make:dto` uses it instead of the package's default.

To work with the hydration functionality you can either use Laravels DI container, or the ready made facade.

Using the container:

```php
class InventoryController
{
    public function __construct(
        private readonly HydratorContract $hydrator,
    ) {}
    
    public function __invoke(InventoryRequest $request)
    {
        $model = Model::query()->create(
            attributes: $this->hydrator->fill(
                class: ModelObject::class,
                properties: $request->validated(),
            )->toArray(),
        );
    }
}
```

To work with the facade, you can do something very similar:

```php
class InventoryController
{
    public function __invoke(InventoryRequest $request)
    {
        $model = Model::query()->create(
            attributes: Hydrator::fill(
                class: ModelObject::class,
                properties: $request->validated(),
            )->toArray(),
        );
    }
}
```

`fill()` is typed with generics, so PHPStan and IDEs that read generic docblocks know that
`Hydrator::fill(class: ModelObject::class, ...)` returns a `ModelObject`, not just a `DataObjectContract`.

## Object Hydration

Under the hood this package uses an [EventSauce](https://eventsauce.io) package, created by [Frank de Jonge](https://twitter.com/frankdejonge). It is possibly the
best package I have found to hydrate objects nicely in PHP. You can find the [documentation here](https://github.com/EventSaucePHP/ObjectHydrator)
if you would like to see what else you are able to do with the package to suit your needs.

## Testing

To run the test suite:

```bash
composer run test
```

## LICENSE

The MIT License (MIT). Please see [License File](./LICENSE) for more information.
