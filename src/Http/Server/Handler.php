<?php

namespace Zapheus\Http\Server;

use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Handler as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Handler implements Contract
{
    /**
     * @var \Zapheus\Contract\Http\Server\Handler
     */
    protected $default;

    /**
     * @var integer
     */
    protected $index = 0;

    /**
     * @var \Zapheus\Contract\Http\Server\Middleware[]
     */
    protected $stack;

    /**
     * @param \Zapheus\Contract\Http\Server\Middleware[] $stack
     * @param \Zapheus\Contract\Http\Server\Handler      $default
     */
    public function __construct(array $stack, Contract $default)
    {
        $this->default = $default;

        $this->stack = $stack;
    }

    /**
     * Dispatches the next available middleware and
     * returns the response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function __invoke(Request $request)
    {
        return $this->handle($request);
    }

    /**
     * Dispatches the next available middleware and
     * returns the response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function handle(Request $request)
    {
        if (! isset($this->stack[$this->index]))
        {
            return $this->default->handle($request);
        }

        $item = $this->stack[$this->index];

        $next = $this->next();

        return $item->process($request, $next);
    }

    /**
     * Returns the next specified middleware.
     *
     * @return \Zapheus\Contract\Http\Server\Handler
     */
    protected function next()
    {
        $next = clone $this;

        $next->index++;

        return $next;
    }
}
