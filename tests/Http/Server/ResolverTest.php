<?php

namespace Zapheus\Http\Server;

use Zapheus\Container\Container;
use Zapheus\Fixture\Http\Middlewares\LastMiddleware;
use Zapheus\Testcase;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ResolverTest extends Testcase
{
    /**
     * @var \Zapheus\Http\Server\Resolver
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_callable_is_resolved()
    {
        $expect = 'Zapheus\Http\Server\Callback';

        $actual = $this->self->resolve(function ()
        {
        });

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_middleware_is_resolved()
    {
        $expect = new LastMiddleware;

        $actual = $this->self->resolve($expect);

        $this->assertSame($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_object_is_resolved()
    {
        $expect = new \stdClass;

        $actual = $this->self->resolve($expect);

        $this->assertSame($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_string_is_resolved()
    {
        $expect = 'Zapheus\Fixture\Http\Middlewares\LastMiddleware';

        $actual = $this->self->resolve($expect);

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $app = new Container;

        $middleware = new LastMiddleware;

        $class = 'Zapheus\Fixture\Http\Middlewares\LastMiddleware';

        $app->set($class, $middleware);

        $this->self = new Resolver($app);
    }
}
