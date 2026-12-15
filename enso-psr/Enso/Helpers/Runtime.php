<?php
declare(strict_types = 1);
/**
 * Class Enso\Helpers\Runtime
 * @author Anton Sadovnikoff <sadovnikoff@gmail.com>
 */

namespace Enso\Helpers;

use JetBrains\PhpStorm\Pure;
use Swoole\Coroutine;

if (!defined("STDIN")) define("STDIN", 0);
if (!defined("STDOUT")) define("STDOUT", 1);

/**
 * Description of Runtime
 *
 * @author Anton Sadovnikoff <sadovnikoff@gmail.com>
 */
final class Runtime
{
    public const EXIT_SUCCESS = 0;
    public const EXIT_FATAL = -1;

    /**
     * PHP built-in server routing support
     *
     * @return bool
     */
    public static function isSapiAsIsHandled(): bool
    {
        if (PHP_SAPI === 'cli-server')
        {
            // Serve static files AS IS
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if (is_file(__DIR__ . $path))
            {
                return true;
            }

            // Explicitly set for URLs with dot
            $_SERVER['SCRIPT_NAME'] = '/index.php';
        }

        return false;
    }

    /**
     * C3 Codeception coverage support
     *
     * @return void
     */
    public static function supportC3(): void
    {
        if ($_ENV['YII_ENV'] !== 'test')
        {
            return;
        }

        $c3 = dirname(__DIR__) . '/../c3.php';

        if (file_exists($c3))
        {
            require_once $c3;
        }
    }

    public static function isCLI(): bool
    {
        return PHP_SAPI === 'cli';
    }

    public static function isFPM(): bool
    {
        return PHP_SAPI === 'fpm-fcgi';
    }

    public static function haveSwoole(): bool
    {
        return extension_loaded('openswoole') || extension_loaded('swoole');
    }

    /**
     * Development or test environment (ENSO_ENV); anything else, including unset, is production
     *
     * @return bool
     */
    public static function isDev(): bool
    {
        return in_array($_ENV['ENSO_ENV'] ?? getenv('ENSO_ENV'), ['dev', 'test'], true);
    }

    /**
     * ENSO_DEBUG flag ("0", "false", "off" and empty are false)
     *
     * @return bool
     */
    public static function isDebug(): bool
    {
        return filter_var($_ENV['ENSO_DEBUG'] ?? getenv('ENSO_DEBUG'), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Long-live process
     *
     * @return bool
     */
    public static function isDaemon(): bool
    {
        return (Runtime::haveSwoole() && Coroutine::getCid() !== -1)
            || Runtime::isGoridge();
    }

    public static function isGoridge(): bool
    {
        return isset($_ENV['RR_MODE']);
    }

    public static function isBot(): bool
    {
        return !empty($_SERVER['HTTP_X_TELEGRAM_BOT_API'])
            || !empty($_GET['bot'])
            || !empty($_POST['bot']);
    }

    public static function isMcp(): bool
    {
        return !empty($_SERVER['HTTP_X_MCP'])
            || !empty($_GET['mcp'])
            || str_contains($_SERVER['REQUEST_URI'] ?? '', '/mcp');
    }

    public static function isOutputPiped(): bool
    {
        return !self::isOutputTty();
    }

    public static function isOutputTty(): bool
    {
        return posix_isatty(\STDOUT);
    }

    public static function isInputPiped(): bool
    {
        return !self::isInputTty();
    }

    public static function isInputTty(): bool
    {
        return posix_isatty(\STDIN);
    }

}