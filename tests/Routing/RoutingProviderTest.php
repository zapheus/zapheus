<?php

namespace Zapheus\Routing;

use Zapheus\Container\Container;
use Zapheus\Provider\Config;
use Zapheus\Testcase;
use Zapheus\Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RoutingProviderTest extends Testcase
{
    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $app;

    /**
     * @var \Zapheus\Contract\Routing\Router
     */
    protected $router;

    /**
     * @var \Zapheus\Routing\RoutingProvider
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_dispatcher_is_registered()
    {
        $expect = new Route('GET', '/', 'HailController@index');

        $dispatcher = Zapheus::DISPATCHER;

        $app = $this->self->register($this->app);

        /** @var \Zapheus\Contract\Routing\Dispatcher */
        $dispatcher = $app->get($dispatcher);

        $actual = $dispatcher->dispatch('GET', '/');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_router_from_container_used()
    {
        $provider = new RoutingProvider;

        $this->app->set(Zapheus::ROUTER, $this->router);

        $expect = new Route('GET', '/', 'HailController@index');

        $dispatcher = Zapheus::DISPATCHER;

        $app = $provider->register($this->app);

        /** @var \Zapheus\Contract\Routing\Dispatcher */
        $dispatcher = $app->get($dispatcher);

        $actual = $dispatcher->dispatch('GET', '/');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_router_is_set()
    {
        $route = new Route('GET', '/test', 'HailController@greet');

        $router = new Router(array($route));

        $config = new Config;

        $app = new Container;

        $app->set(RoutingProvider::CONFIG, $config);

        $provider = new RoutingProvider;

        $provider->setRouter($router);

        $app = $provider->register($app);

        $expect = $route;

        /** @var \Zapheus\Contract\Routing\Dispatcher */
        $dispatcher = $app->get(Zapheus::DISPATCHER);

        $actual = $dispatcher->dispatch('GET', '/test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $config = new Config;

        $app = new Container;

        $route = new Route('GET', '/', 'HailController@index');

        $this->router = new Router(array($route));

        $app->set(get_class($this->router), $this->router);

        $config->set('app.router', 'Zapheus\Routing\Router');

        $app = $app->set(RoutingProvider::CONFIG, $config);

        $this->app = $app;

        $this->self = new RoutingProvider;
    }
}
