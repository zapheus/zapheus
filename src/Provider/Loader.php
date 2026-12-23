<?php

namespace Zapheus\Provider;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Loader
{
    /**
     * Loads the configuration data from the specified path.
     *
     * @param string $path
     *
     * @return array<string, mixed>
     */
    public function load($path)
    {
        $data = array();

        $path = str_replace('\\', '/', $path);

        if (is_file($path))
        {
            $data[$this->name(basename($path))] = require $path;

            return $data;
        }

        foreach ($this->files($path) as $file)
        {
            $name = ltrim(str_replace($path, '', $file), '/');

            $data[$this->name($name)] = require $file;
        }

        return $data;
    }

    /**
     * Returns the list of PHP files from the specified directory.
     *
     * @param string $path
     *
     * @return string[]
     */
    protected function files($path)
    {
        $result = array();

        $items = glob($path . '/*');

        if (! is_array($items))
        {
            return $result;
        }

        foreach ($items as $file)
        {
            $file = str_replace('\\', '/', $file);

            if (is_dir($file))
            {
                $result = array_merge($result, $this->files($file));

                continue;
            }

            if (substr($file, -4) === '.php')
            {
                $result[] = $file;
            }
        }

        return $result;
    }

    /**
     * Converts the specified path into a dot notation key.
     *
     * @param string $path
     *
     * @return string
     */
    protected function name($path)
    {
        $path = str_replace(array('\\', '/'), '.', $path);

        return strtolower(basename($path, '.php'));
    }
}
