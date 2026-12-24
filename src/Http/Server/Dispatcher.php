<?php

namespace Zapheus\Http\Server;

use Zapheus\Container\ReflectionContainer;
use Zapheus\Contract\Container\Container;
use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Dispatcher as Contract;
use Zapheus\Contract\Http\Server\Handler as Handle;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Dispatcher implements Contract
{
    /**
     * @var \Zapheus\Contract\Container\Container
     */
    protected $container;

    /**
     * @var \Zapheus\Http\Server\Resolver
     */
    protected $resolver;

    /**
     * @var \Zapheus\Contract\Http\Server\Middleware[]
     */
    protected $stack = array();

    /**
     * @param \Zapheus\Contract\Http\Server\Middleware[] $stack
     */
    public function __construct(array $stack = array())
    {
        $this->container = new ReflectionContainer;

        $this->resolver = new Resolver($this->container);

        $this->setStack($stack);
    }

    /**
     * Dispatches the defined middleware stack.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function dispatch(Request $request)
    {
        return $this->process($request, new ErrorHandler);
    }

    /**
     * Returns the container.
     *
     * @return \Zapheus\Contract\Container\Container
     */
    public function getContainer()
    {
        return $this->container;
    }

    /**
     * Returns the list of added middlewares.
     *
     * @return \Zapheus\Contract\Http\Server\Middleware[]
     */
    public function getStack()
    {
        return $this->stack;
    }

    /**
     * Processes an incoming request and returns a response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     * @param \Zapheus\Contract\Http\Server\Handler  $handler
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function process(Request $request, Handle $handler)
    {
        $next = new Handler($this->stack, $handler);

        return $next->handle($request);
    }

    /**
     * Adds a new middleware to the end of the stack.
     *
     * @param mixed $middleware
     *
     * @return self
     */
    public function push($middleware)
    {
        if (! is_array($middleware))
        {
            $item = $this->resolver->resolve($middleware);

            $this->stack[] = $item;

            return $this;
        }

        foreach ($middleware as $item)
        {
            $this->push($item);
        }

        return $this;
    }

    /**
     * Sets the container for binding middleware dependencies.
     *
     * @param \Zapheus\Contract\Container\Container $container
     *
     * @return self
     */
    public function setContainer(Container $container)
    {
        $this->container = $container;

        $this->resolver->setContainer($container);

        return $this;
    }

    /**
     * Sets a new stack of middlewares.
     *
     * @param mixed[] $stack
     *
     * @return self
     */
    public function setStack($stack)
    {
        $result = array();

        foreach ($stack as $item)
        {
            $item = $this->resolver->resolve($item);

            $result[] = $item;
        }

        $this->stack = $result;

        return $this;
    }
}
