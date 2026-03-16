<?php 

namespace Coleo\RequestHandler;

interface RequestHandlerFactoryInterface
{
    public function create(string $name): AbstractRequestHandler;
}