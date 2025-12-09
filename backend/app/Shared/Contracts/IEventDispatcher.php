<?php

namespace App\Shared\Contracts;

interface IEventDispatcher
{
    public function dispatch(IDomainEvent $event): void;
}