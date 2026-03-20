<?php

declare(strict_types=1);

namespace Coleo\RequestHandler;

use Psr\Container\ContainerInterface;

final class RequestHandlerFactory implements RequestHandlerFactoryInterface
{
    public function __construct(private string $namespace, private ContainerInterface $co)
    {
    }

    public function create(string $name): AbstractRequestHandler
    {
        $fullClassName = $this->namespace . '\\' . ucfirst($name) . "RequestHandler";
        if (
            class_exists($fullClassName)
            && in_array(AbstractRequestHandler::class, class_parents($fullClassName))
        ) {
            return new $fullClassName($this->co);
        } else {
            throw new \Exception("$fullClassName not found", 1);
        }
    }
}
