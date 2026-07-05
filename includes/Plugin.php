<?php
/**
 * Top-level plugin bootstrap.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager;

use SmartTaskManager\Admin\AdminAssetsServiceProvider;
use SmartTaskManager\Admin\AdminMenuServiceProvider;
use SmartTaskManager\Ajax\AjaxServiceProvider;
use SmartTaskManager\Cpt\TaskPostTypeServiceProvider;
use SmartTaskManager\Illuminate\Container;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Creates the container and registers every feature ServiceProvider.
 */
class Plugin {

    /**
     * @var Container
     */
    private $container;

    public function __construct() {
        $this->container = new Container();
    }

    /**
     * Registers all service providers.
     */
    public function boot() {
        $this->container->register( new TaskPostTypeServiceProvider() );
        $this->container->register( new AdminMenuServiceProvider() );
        $this->container->register( new AdminAssetsServiceProvider() );
        $this->container->register( new AjaxServiceProvider() );
    }
}
