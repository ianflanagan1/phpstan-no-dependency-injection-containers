# phpstan-no-dependency-injection-containers

A PHPStan rule that reports code that refers to a dependency-injection container. A container hides what each class is given, and a class it can't build fails at run time. Built by hand in the entrypoint, a missing argument fails in PHPStan.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-dependency-injection-containers
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-dependency-injection-containers/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

| Identifier | Reports |
|---|---|
| `noDependencyInjectionContainers.reference` | A class in `Psr\Container\*`, `DI\*`, `Symfony\Component\DependencyInjection\*`, `Illuminate\Container\*`, `Illuminate\Contracts\Container\*`, `League\Container\*`, `Laminas\ServiceManager\*`, `Nette\DI\*`, `Pimple\*` |

A class is reported once in each file, where the file first refers to it. The package it comes from needn't be installed.

## What it doesn't find

- A container that isn't listed, or one that a framework hands over under a class of its own.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
