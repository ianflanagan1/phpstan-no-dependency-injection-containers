<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoDependencyInjectionContainers\Tests;

use IanFlanagan\PhpstanNameBans\BannedReferencesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * The rule as rules.neon registers it
 *
 * @extends RuleTestCase<BannedReferencesRule>
 */
final class ContainersBanTest extends RuleTestCase
{
    public function test_each_banned_class_and_namespace_is_reported_with_what_to_do_instead(): void
    {
        $this->analyse([__DIR__ . '/data/references.php'], [
            ['`Psr\Container\Thing` is from a dependency-injection container, which hides what each class is given.', 5, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`DI\Thing` is from a dependency-injection container, which hides what each class is given.', 6, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`Symfony\Component\DependencyInjection\Thing` is from a dependency-injection container, which hides what each class is given.', 7, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`Illuminate\Container\Thing` is from a dependency-injection container, which hides what each class is given.', 8, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`Illuminate\Contracts\Container\Thing` is from a dependency-injection container, which hides what each class is given.', 9, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`League\Container\Thing` is from a dependency-injection container, which hides what each class is given.', 10, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`Laminas\ServiceManager\Thing` is from a dependency-injection container, which hides what each class is given.', 11, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`Nette\DI\Thing` is from a dependency-injection container, which hides what each class is given.', 12, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
            ['`Pimple\Thing` is from a dependency-injection container, which hides what each class is given.', 13, 'Construct each adapter and orchestrator in the entrypoint and pass it in.'],
        ]);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(BannedReferencesRule::class);
    }
}
