<?php

namespace Zapheus\Provider;

use Zapheus\Contract\Provider\Config as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Config implements Contract
{
    /**
     * @var array<string, mixed>
     */
    protected $data = array();

    /**
     * Returns all the stored configurations.
     *
     * @return array<string, mixed>
     */
    public function all()
    {
        return $this->data;
    }

    /**
     * Returns the value from the specified key.
     *
     * @param string     $key
     * @param mixed|null $default
     *
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $data = $this->data;

        foreach (array_filter(explode('.', $key)) as $index)
        {
            if (! is_array($data) || ! array_key_exists($index, $data))
            {
                return $default;
            }

            $data = $data[$index];
        }

        return $data !== null ? $data : $default;
    }

    /**
     * Loads the configuration data from the specified path.
     *
     * @param string $path
     *
     * @return self
     */
    public function load($path)
    {
        $loader = new Loader;

        $items = $loader->load($path);

        foreach ($items as $key => $value)
        {
            $this->set($key, $value);
        }

        return $this;
    }

    /**
     * Sets the value to the specified key.
     *
     * @param string $key
     * @param mixed  $value
     *
     * @return self
     */
    public function set($key, $value)
    {
        $keys = explode('.', $key);

        $keys = array_values(array_filter($keys));

        $count = count($keys);

        if ($count === 0)
        {
            return $this;
        }

        if ($count === 1)
        {
            $this->data[$keys[0]] = $value;

            return $this;
        }

        $nested = $value;

        for ($i = $count - 1; $i >= 1; $i--)
        {
            $nested = array($keys[$i] => $nested);
        }

        $root = $keys[0];

        if (isset($this->data[$root]) && is_array($this->data[$root]))
        {
            $this->data[$root] = array_replace_recursive($this->data[$root], $nested);
        }
        else
        {
            $this->data[$root] = $nested;
        }

        return $this;
    }

    /**
     * Sets the whole configuration data.
     *
     * @param array<string, mixed> $data
     *
     * @return self
     */
    public function setData(array $data)
    {
        $this->data = $data;

        return $this;
    }
}
