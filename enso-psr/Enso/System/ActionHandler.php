<?php
declare(strict_types = 1);
/**
 * Class Enso\System\ActionInterface
 * @author Anton Sadovnikoff <sadovnikoff@gmail.com>
 */

namespace Enso\System;

use Enso\Enso;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Enso\Relay\
    {Response, MiddlewareInterface};
use Psr\Http\Message\RequestInterface;

/**
 * Description of ActionInterface
 *
 * @author Anton Sadovnikoff <sadovnikoff@gmail.com>
 */
abstract class ActionHandler implements MiddlewareInterface
{
    protected ?Enso $_context;
    protected RequestInterface $_request;

    /**
     * @param Enso|null $context
     */
    public function __construct(?Enso &$context = null)
    {
        $this->_context = &$context;

        $this->init();
    }

    public function init(): void
    {
        ;
    }

    /**
     *
     * @param RequestInterface $request
     * @param callable|null $next
     * @return Response
     */
    public function handle(RequestInterface $request, ?callable $next = null): ResponseInterface
    {
        $this->_request = $request;

        $response = ($this) (); // __invoke() current ansector's object to -- "run" action

        return $response instanceof ResponseInterface
            ? $response
            : new Response($response)
        ;
    }

    public function getRequest(): RequestInterface
    {
        return $this->_request;
    }

    /**
     * Single Action use
     */
    public function __invoke()
    {
        return null;
    }
}