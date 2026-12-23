<?php

namespace Zapheus\Http;

use Zapheus\Container\Container;
use Zapheus\Provider\Config;
use Zapheus\Testcase;
use Zapheus\Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class MessageProviderTest extends Testcase
{
    /**
     * @var \Zapheus\Contract\Container\Writable
     */
    protected $app;

    /**
     * @var \Zapheus\Contract\Provider\Provider
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_request_is_registered()
    {
        $app = $this->self->register($this->app);

        /** @var \Zapheus\Contract\Http\Message\Request */
        $request = $app->get(Zapheus::REQUEST);

        $expect = 'roug.in';

        $server = $request->getServerParams();

        $actual = $server['SERVER_NAME'];

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $config = new Config;

        $app = new Container;

        $server = array();

        $server['REQUEST_METHOD'] = 'GET';
        $server['REQUEST_URI'] = '/';
        $server['SERVER_NAME'] = 'roug.in';
        $server['SERVER_PORT'] = 8000;

        $config->set('app.http.server', $server);

        $app->set(MessageProvider::CONFIG, $config);

        $this->app = $app;

        $this->self = new MessageProvider;
    }
}
