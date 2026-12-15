<?php

namespace Enso\System;

use Enso\Helpers\Runtime;
use Enso\Relay\EmitterInterface;
use Enso\Relay\Response;
use GuzzleHttp\Psr7\BufferStream;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Yiisoft\Http\Status;

class ExceptionHandler
{
    protected RequestInterface $_request;
    protected EmitterInterface $_emitter;

    /**
     * @param RequestInterface $request
     * @param mixed $emitter
     */
    public function __construct(RequestInterface $request, EmitterInterface $emitter)
    {
        $this->_request = $request;
        $this->_emitter = $emitter;
    }

    public function handle(\Throwable $throwable): ResponseInterface
    {
        /**
         * @OA\Schema(
         *     schema="ExceptionResponse",
         *     required={"class", "message"},
         *     @OA\Property(
         *         property="class",
         *         type="string",
         *     ),
         *     @OA\Property(
         *         property="message",
         *         type="string"
         *     )
         * )
         */
        if (Runtime::isDev())
        {
            $data = [
                'class' => $throwable::class,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'trace' => Runtime::isDebug() ? $throwable->getTrace() : null,
            ];
        }
        else
        {
            // messages and traces can carry secrets taken from the environment (API keys in URLs, DSNs):
            // outside dev/test they go to the error log only
            error_log((string) $throwable);

            $data = [
                'class' => $throwable::class,
                'message' => 'Internal server error',
            ];
        }

        $response = (new Response($data))
            ->withStatus(Status::INTERNAL_SERVER_ERROR, 'Internal server error')
            ->withHeader('Access-Control-Allow-Origin', '*')
            ->withHeader('Content-type', 'application/json')
            ->collapse(force: true);

        if (!Runtime::isDaemon())
        {
            $this->_emitter
                ->emit($response);

            exit (Runtime::EXIT_FATAL);
        }

        return $response;
    }
}