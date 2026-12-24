<?php

namespace Zapheus\Contract\Http\Server;

use Zapheus\Contract\Http\Message\Request;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
interface Dispatcher extends Middleware
{
    /**
     * Dispatches the defined middleware stack.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function dispatch(Request $request);

    /**
     * Returns the list of added middlewares.
     *
     * @return \Zapheus\Contract\Http\Server\Middleware[]
     */
    public function getStack();

    /**
     * Adds a new middleware to the end of the stack.
     *
     * @param mixed $middleware
     *
     * @return self
     */
    public function push($middleware);

    /**
     * Sets a new stack of middlewares.
     *
     * @param mixed[] $stack
     *
     * @return self
     */
    public function setStack($stack);
}
