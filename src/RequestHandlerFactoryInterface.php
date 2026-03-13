<?php 

namespace QuizzCore\RequestHandler;

interface RequestHandlerFactoryInterface
{
    public function create(string $name): AbstractRequestHandler;
}