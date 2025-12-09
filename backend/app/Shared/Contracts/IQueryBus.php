<?php

namespace App\Shared\Contracts;

interface IQueryBus
{
    public function ask($query);
}