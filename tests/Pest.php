<?php

/**
 * Pest configuration for the add-on.
 *
 * Integration tests boot a minimal Statamic through Orchestra Testbench via
 * `Tests\TestCase`; Unit tests stay on PHPUnit's own base class and boot
 * nothing. Shared helpers and custom expectations go here when the suite
 * grows them.
 */

declare(strict_types=1);

use Illuminate\Support\Collection;
use UAMSWeb\Aether\Forms\AlpineCsp\Tests\TestCase;

pest()->extend(TestCase::class)->in('Integration');

/**
 * Resolve one of Statamic's handle-keyed registries from the container.
 *
 * Statamic binds `statamic.fieldtypes` and `statamic.form-js-drivers` as
 * collections, but the container returns them untyped. Checking the instance
 * here gives the tests a typed collection, and a binding that stops being one
 * fails the test that reads it with the binding named.
 *
 * @param  string  $binding  The container binding, such as `statamic.fieldtypes`.
 * @return Collection<array-key, mixed> The registry the binding holds.
 */
function statamicRegistry(string $binding): Collection
{
    $registry = app($binding);

    if (! $registry instanceof Collection) {
        throw new UnexpectedValueException("The {$binding} binding is not a collection.");
    }

    return $registry;
}
