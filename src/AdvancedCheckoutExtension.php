<?php namespace Mayarun\AdvancedCheckoutExtension;

use Anomaly\Streams\Platform\Addon\Extension\Extension;

class AdvancedCheckoutExtension extends Extension
{
    /**
     * This extension provides an advanced checkout for the checkouts module.
     *
     * This should contain the dot namespace
     * of the addon this extension is for followed
     * by the purpose.variation of the extension.
     *
     * For example anomaly.module.store::gateway.stripe
     *
     * @var string|null
     */
    protected $provides = 'anomaly.module.checkouts::checkout.advanced';

}
