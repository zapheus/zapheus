<?php

namespace Zapheus\Contract\Provider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
interface Config
{
    /**
     * Returns all the stored configurations.
     *
     * @return array<string, mixed>
     */
    public function all();

    /**
     * Returns the value from the specified key.
     *
     * @param string     $key
     * @param mixed|null $default
     *
     * @return mixed
     */
    public function get($key, $default = null);

    /**
     * Loads the configuration data from the specified path.
     *
     * @param string $path
     *
     * @return self
     */
    public function load($path);

    /**
     * Sets the value to the specified key.
     *
     * @param string $key
     * @param mixed  $value
     *
     * @return self
     */
    public function set($key, $value);

    /**
     * Sets the whole configuration data.
     *
     * @param array<string, mixed> $data
     *
     * @return self
     */
    public function setData(array $data);
}
