<?php
/**
 * Docket Cache.
 *
 * @author  Nawawi Jamili
 * @license MIT
 *
 * @see    https://github.com/nawawi/docket-cache
 */

namespace Nawawi\DocketCache;

\defined('ABSPATH') || exit;

/**
 * Read-only stream for include. OPcache does not cache scripts from a user stream,
 * so include through it returns the cache file as it is on disk.
 */
final class CacheStream
{
    const PROTOCOL = 'docketcache';

    /**
     * Stream context, set by PHP.
     *
     * @var resource|null
     */
    public $context;

    /**
     * File handle.
     *
     * @var resource|false
     */
    private $handle = false;

    /**
     * Stream path for $file, or false if the stream cannot be registered.
     */
    public static function path($file)
    {
        if (!\in_array(self::PROTOCOL, stream_get_wrappers(), true) && !@stream_wrapper_register(self::PROTOCOL, __CLASS__)) {
            return false;
        }

        return self::PROTOCOL.'://'.$file;
    }

    private static function file($path)
    {
        return substr($path, \strlen(self::PROTOCOL) + 3);
    }

    public function stream_open($path, $mode, $options, &$opened_path)
    {
        if ('r' !== $mode[0]) {
            return false;
        }

        $this->handle = @fopen(self::file($path), 'rb');

        return false !== $this->handle;
    }

    public function stream_read($count)
    {
        return fread($this->handle, $count);
    }

    public function stream_eof()
    {
        return feof($this->handle);
    }

    public function stream_stat()
    {
        return fstat($this->handle);
    }

    public function url_stat($path, $flags)
    {
        return @stat(self::file($path));
    }

    public function stream_set_option($option, $arg1, $arg2)
    {
        return false;
    }

    public function stream_close()
    {
        if (\is_resource($this->handle)) {
            fclose($this->handle);
        }
    }
}
