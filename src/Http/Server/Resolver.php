<?php

namespace Zapheus\Http\Server;

use Zapheus\Contract\Container\Container;
use Zapheus\Contract\Http\Server\Middleware;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Resolver
{
    /**
     * @var \Zapheus\Contract\Container\Container
     */
    protected $container;

    /**
     * @param \Zapheus\Contract\Container\Container $container
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Transforms the middleware into its counterpart.
     *
     * @param mixed $middleware
     *
     * @return \Zapheus\Contract\Http\Server\Middleware
     */
    public function resolve($middleware)
    {
        if ($middleware instanceof Middleware)
        {
            return $middleware;
        }

        if (is_string($middleware))
        {
            /** @var \Zapheus\Contract\Http\Server\Middleware */
            return $this->container->get($middleware);
        }

        if (is_callable($middleware))
        {
            /** @var callable $middleware */
            return new Callback($middleware);
        }

        /** @var \Zapheus\Contract\Http\Server\Middleware */
        return $middleware;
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

        return $this;
    }
}
