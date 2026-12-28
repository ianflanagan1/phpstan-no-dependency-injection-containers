<?php

namespace Fixture;

use Psr\Container\Thing as Alias0;
use DI\Thing as Alias1;
use Symfony\Component\DependencyInjection\Thing as Alias2;
use Illuminate\Container\Thing as Alias3;
use Illuminate\Contracts\Container\Thing as Alias4;
use League\Container\Thing as Alias5;
use Laminas\ServiceManager\Thing as Alias6;
use Nette\DI\Thing as Alias7;
use Pimple\Thing as Alias8;
use Fixture\Containers;

final class Uses
{
    public function __construct(private Containers $containers)
    {
    }
}
