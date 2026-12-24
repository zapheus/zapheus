<?php

namespace Zapheus\Http\Server;

use Zapheus\Contract\Container\Writable;
use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Handler as Contract;
use Zapheus\Contract\Routing\Route;
use Zapheus\Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RoutingHandler implements Contract
{
    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $container;

    /**
     * @param \Zapheus\Contract\Container\Writable $container
     */
    public function __construct(Writable $container)
    {
        $this->container = $container;
    }

    /**
     * Dispatch the next available middleware and return the response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function handle(Request $request)
    {
        $route = $this->dispatch($request);

        $handler = new ResolverHandler($this->container, $route);

        if (count($route->getMiddlewares()) === 0)
        {
            return $handler->handle($request);
        }

        $items = $route->getMiddlewares();

        $dispatch = new Dispatcher($items);

        $dispatch = $dispatch->setContainer($this->container);

        return $dispatch->process($request, $handler);
    }

    /**
     * Dispatches against the provided HTTP method verb and URI.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Routing\Route
     */
    protected function dispatch(Request $request)
    {
        $attr = Zapheus::ROUTE_ATTRIBUTE;

        $route = $request->getAttribute($attr);

        if ($route instanceof Route)
        {
            return $route;
        }

        $class = Zapheus::DISPATCHER;

        /** @var \Zapheus\Contract\Routing\Dispatcher */
        $dispatch = $this->container->get($class);

        $uri = $request->getUri()->getPath();

        $method = $request->getMethod();

        return $dispatch->dispatch($method, $uri);
    }
}
