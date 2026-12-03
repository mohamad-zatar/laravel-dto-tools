<?php

declare(strict_types=1);

namespace MohamadZatar\DataObjects\Tests\Types;

use MohamadZatar\DataObjects\Contracts\HydratorContract;
use MohamadZatar\DataObjects\Facades\Hydrator;
use MohamadZatar\DataObjects\Hydrator\Hydrate;
use MohamadZatar\DataObjects\Tests\Stubs\Test;

use function PHPStan\Testing\assertType;

/**
 * Static type checks, verified by PHPStan (`composer static`). Not executed by Pest.
 */
function contractReturnsTheRequestedClass(HydratorContract $hydrator): void
{
    assertType(Test::class, $hydrator->fill(Test::class, ['name' => 'value']));
}

function hydrateReturnsTheRequestedClass(Hydrate $hydrator): void
{
    assertType(Test::class, $hydrator->fill(Test::class, ['name' => 'value']));
}

function facadeReturnsTheRequestedClass(): void
{
    assertType(Test::class, Hydrator::fill(Test::class, ['name' => 'value']));
}
