<?php

namespace App\Shared\Contracts;

interface ICommandBus
{
    public function dispatch($command);
}