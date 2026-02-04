<?php namespace Mayarun\AdvancedCheckoutExtension;

use Anomaly\Streams\Platform\Addon\AddonServiceProvider;

class AdvancedCheckoutExtensionServiceProvider extends AddonServiceProvider
{
    /**
     * The addon API routes.
     *
     * @type array|null
     */
    protected $api = [];

    /**
     * The addon routes.
     *
     * @type array|null
     */
    protected $routes = [];

    /**
     * The addon class bindings.
     *
     * @type array|null
     */
    protected $bindings = [];

    /**
     * The addon singleton bindings.
     *
     * @type array|null
     */
    protected $singletons = [];

}
