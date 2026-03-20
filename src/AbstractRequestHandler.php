<?php

declare(strict_types=1);

namespace Coleo\RequestHandler;

use GuzzleHttp\Psr7\Response;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

abstract class AbstractRequestHandler implements RequestHandlerInterface
{
    public function __construct(private ContainerInterface $co)
    {
    }

    public function get(string $id)
    {
        return $this->co->has($id) ? $this->co->get($id) : throw new \Exception("Value not found", 1);
    }


    protected function makeResponse(string $body, int $code = 200): ResponseInterface
    {
        return new Response($code, [], $body);
    }

    abstract public function handle(ServerRequestInterface $request): ResponseInterface;
}
