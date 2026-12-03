<?php

declare(strict_types=1);

use MohamadZatar\DataObjects\Contracts\DataObjectContract;
use MohamadZatar\DataObjects\Contracts\HydratorContract;
use MohamadZatar\DataObjects\Facades\Hydrator;
use MohamadZatar\DataObjects\Tests\Stubs\Test;

it('resolves the facade through the hydrator contract binding', function () {
    $this->app->instance(HydratorContract::class, new class () implements HydratorContract {
        public function fill(string $class, array $properties): DataObjectContract
        {
            return new Test(name: 'from-custom-hydrator');
        }
    });

    Hydrator::clearResolvedInstances();

    expect(Hydrator::fill(Test::class, ['name' => 'ignored'])->toArray())
        ->toBe(['name' => 'from-custom-hydrator']);
});
