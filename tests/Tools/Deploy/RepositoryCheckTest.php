<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/admiro.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Admiro\Tests\Tools\Deploy;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Simplysmart\Admiro\Tools\Deploy\RepositoryCheck;
use Simplysmart\Admiro\Tools\Deploy\RepositoryReport;
use Simplysmart\Admiro\Tools\PrivatePackages\RepositorySource;
use Simplysmart\Admiro\Tools\Process\ProcessRunner;

/**
 * Repozytoria sprawdzane przed wdrożeniem: projekt i lokalne paczki z repozytoriów `path` w composer.json (także obok
 * projektu, `../packages/*\/*`), a bez nich domyślne `packages/*\/*`; tylko w katalogach tymczasowych.
 */
final class RepositoryCheckTest extends TestCase
{
    private string $base;

    protected function setUp(): void
    {
        $this->base = sys_get_temp_dir() . '/repository-check-' . bin2hex(random_bytes(4));
        mkdir($this->base . '/project/.git', recursive: true);
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg($this->base));
    }

    #[Test]
    public function packages_next_to_the_project_come_from_the_path_repositories_of_composer_json(): void
    {
        mkdir($this->base . '/packages/acme/core/.git', recursive: true);
        mkdir($this->base . '/project/packages/acme/old/.git', recursive: true);
        file_put_contents($this->base . '/project/composer.json', json_encode(['repositories' => [['type' => 'path', 'url' => '../packages/*/*']]]));

        $report = $this->check($this->base . '/project', [$this->base . '/project/../packages/acme/core']);

        $this->assertSame(['../packages/acme/core'], $report->unpushed);
    }

    #[Test]
    public function without_path_repositories_the_packages_directory_of_the_project_is_checked(): void
    {
        mkdir($this->base . '/project/packages/acme/core/.git', recursive: true);

        $report = $this->check($this->base . '/project', [$this->base . '/project/packages/acme/core']);

        $this->assertSame(['packages/acme/core'], $report->unpushed);
    }

    /**
     * @param list<string> $unpushed Katalogi z niewypchniętymi commitami.
     */
    private function check(string $root, array $unpushed): RepositoryReport
    {
        $processes = new class implements ProcessRunner {
            public function run(array $command, ?string $input = null, ?string $directory = null): int
            {
                return 0;
            }

            public function capture(array $command, ?string $directory = null): string
            {
                return '';
            }
        };
        $repositories = new class ($unpushed) implements RepositorySource {
            /**
             * @param list<string> $unpushed
             */
            public function __construct(private readonly array $unpushed) {}

            public function originUrl(string $directory): ?string
            {
                return null;
            }

            public function hasUnpushedCommits(string $directory): bool
            {
                return in_array($directory, $this->unpushed, true);
            }
        };

        return (new RepositoryCheck($processes, $repositories))->check($root);
    }
}
