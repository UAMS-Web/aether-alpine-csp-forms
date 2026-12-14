<?php

declare(strict_types=1);

use Statamic\Addons\Manifest;
use UAMSWeb\Aether\Forms\AlpineCsp\Tests\TestCase;

/**
 * Each parallel worker boots on its own add-on manifest.
 *
 * @command  vendor/bin/pest tests/Integration/TestCaseTest.php --parallel --processes=2
 */
it('names an add-on manifest per worker token', function (mixed $token, ?string $expected): void {
    // Expect a file of its own for a usable token, and none otherwise
    expect(TestCase::addonsCachePath($token))->toBe($expected);
})->with([
    'string token' => ['2', 'bootstrap/cache/test_2_addons.php'],
    'integer token' => [3, 'bootstrap/cache/test_3_addons.php'],
    'no token' => [null, null],
    'array token' => [[1], null],
]);

it("boots Statamic on this worker's own add-on manifest", function (): void {
    // Boot again from a clean variable, as the first test in a worker does
    unset($_SERVER['STATAMIC_ADDONS_CACHE']);
    $this->refreshApplication();

    // In a parallel run the worker's own file, and Statamic's usual one in a serial run
    $expected = TestCase::addonsCachePath($_SERVER['TEST_TOKEN'] ?? null) ?? 'bootstrap/cache/addons.php';

    expect(app(Manifest::class)->manifestPath)->toBe(app()->basePath($expected));
});
