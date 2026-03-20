<?php

declare(strict_types=1);

namespace Coleo\RequestHandler;

interface RequestHandlerFactoryInterface
{
    public function create(string $name): AbstractRequestHandler;
}
