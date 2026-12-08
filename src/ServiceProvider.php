<?php

declare(strict_types=1);

namespace UAMSWeb\Aether\Forms\AlpineCsp;

use Illuminate\Contracts\Foundation\Application;
use Statamic\Providers\AddonServiceProvider;
use UAMSWeb\Aether\Forms\AlpineCsp\JsDrivers\AlpineCsp;
use UAMSWeb\Aether\Forms\AlpineCsp\JsDrivers\AlpinePrecognitionCsp;

/**
 * Service provider for the add-on.
 *
 * The host application discovers it through `extra.laravel.providers` in
 * `composer.json`. It registers the CSP-safe Alpine form JS driver and publishes
 * the front-end asset the driver's output depends on.
 *
 * Statamic auto-discovers extensions from a fixed list of directories, and form JS
 * drivers are not in it: `ExtensionServiceProvider::registerFormJsDrivers()` seeds
 * the `statamic.form-js-drivers` collection from a hardcoded array of core drivers.
 * A driver outside core has to register itself.
 */
class ServiceProvider extends AddonServiceProvider
{
    /**
     * The Vite build of the Control Panel assets. `input` and `publicDirectory`
     * must match `vite.config.js`; the built files are committed under
     * `resources/dist`.
     *
     * It is set in the constructor rather than as a property initializer, because
     * PCOV never reports an initializer as executed and mutation testing would
     * then class every entry as uncovered.
     *
     * @var array{input: list<string>, publicDirectory: string}
     */
    protected $vite;

    /**
     * The built front-end script, published into the host's `public/vendor/aether-alpine-csp-forms/`
     * directory as `alpine-csp.js` for the host's layout to load before Alpine starts.
     * It is built by `vite.frontend.config.js`.
     *
     * @var array<string, string>
     */
    // PCOV never reports a property initializer as executed, so Pest classes every mutant of this
    // array as uncovered although `ServiceProviderTest` asserts it. Each mutant was applied by
    // hand and killed by that test.
    // @pest-mutate-ignore: RemoveArrayItem, ConcatRemoveLeft, ConcatRemoveRight, ConcatSwitchSides
    protected $publishables = [
        __DIR__.'/../resources/dist/frontend' => 'frontend',
    ];

    /**
     * Create the provider and set its Vite build configuration.
     *
     * @param  Application  $app  The application the provider registers into.
     */
    public function __construct($app)
    {
        parent::__construct($app);

        // Point Vite at the Control Panel entries and their committed build directory
        $this->vite = [
            'input' => [
                'resources/js/cp.js',
                'resources/css/cp.css',
            ],
            'publicDirectory' => 'resources/dist',
        ];
    }

    /**
     * Boot the add-on once Statamic has booted.
     *
     * Registration happens here rather than in `register()` because
     * `AbstractJsDriver::register()` writes into the `statamic.form-js-drivers`
     * container instance and returns silently when it is absent. Statamic binds that
     * instance during its own `register()` phase, so this runs after it.
     */
    public function bootAddon(): void
    {
        // Register the CSP-safe Alpine driver as `alpine_csp`, leaving Statamic's stock
        // `alpine` driver in place for anything that still selects it
        AlpineCsp::register();

        // Register the CSP-safe counterpart of Statamic's `alpine_precognition` driver as
        // `alpine_precognition_csp`
        AlpinePrecognitionCsp::register();
    }
}
