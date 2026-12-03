<?php

declare(strict_types=1);

namespace MohamadZatar\DataObjects\Contracts;

interface HydratorContract
{
    /**
     * Fill a data object with properties.
     *
     * @template T of DataObjectContract
     *
     * @param  class-string<T>  $class  The class name of the data object to be filled.
     * @param  array<string, mixed>  $properties  An associative array of properties to populate the data object with.
     * @return T The populated data object.
     */
    public function fill(string $class, array $properties): DataObjectContract;
}
