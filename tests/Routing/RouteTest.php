<?php

namespace Zapheus\Routing;

use Zapheus\Testcase;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RouteTest extends Testcase
{
    /**
     * @var \Zapheus\Routing\Route
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_empty_uri_does_not_trigger_notice()
    {
        $level = error_reporting(E_ALL);

        $this->error = null;

        set_error_handler(array($this, 'catchError'));

        $route = new Route('GET', '', 'HailController@greet');

        restore_error_handler();

        error_reporting($level);

        $this->assertNull($this->error);

        $this->assertEquals('/', $route->getUri());
    }

    /**
     * @return void
     */
    public function test_passed_if_route_uri_is_returned()
    {
        $expect = '/test';

        $actual = $this->self->getUri();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Route('GET', '/test', 'HailController@greet');
    }
}
