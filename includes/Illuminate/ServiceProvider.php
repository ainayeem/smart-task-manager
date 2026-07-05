<?php
/**
 * Base service provider.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Illuminate;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Every feature of the plugin (CPT registration, admin menu, admin assets, ...)
 * extends this class and wires its own WordPress hooks inside register().
 */
abstract class ServiceProvider {

    /**
     * Registers hooks/filters for this provider.
     */
    abstract public function register();
}
