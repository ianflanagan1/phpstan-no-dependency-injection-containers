<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoDependencyInjectionContainers;

use IanFlanagan\PhpstanNameBans\ReferenceBan;
use IanFlanagan\PhpstanNameBans\Report;
use Override;

final readonly class ContainersBan implements ReferenceBan
{
    #[Override]
    public function names(): array
    {
        return [
            'Psr\Container\*',
            'DI\*',
            'Symfony\Component\DependencyInjection\*',
            'Illuminate\Container\*',
            'Illuminate\Contracts\Container\*',
            'League\Container\*',
            'Laminas\ServiceManager\*',
            'Nette\DI\*',
            'Pimple\*',
        ];
    }

    #[Override]
    public function report(string $name): Report
    {
        return new Report('noDependencyInjectionContainers.reference', 'is from a dependency-injection container, which hides what each class is given', 'Construct each adapter and orchestrator in the entrypoint and pass it in.');
    }
}
