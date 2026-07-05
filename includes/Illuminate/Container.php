<?php
/**
 * Minimal service container.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Illuminate;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Holds and registers every ServiceProvider the plugin boots.
 */
class Container {

    /**
     * Registered providers.
     *
     * @var ServiceProvider[]
     */
    private $providers = array();

    /**
     * Registers a provider and immediately calls its register() method.
     *
     * @param ServiceProvider $provider Provider instance.
     */
    public function register( ServiceProvider $provider ) {
        $this->providers[] = $provider;
        $provider->register();
    }
}
