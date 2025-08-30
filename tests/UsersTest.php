<?php

declare(strict_types=1);

namespace PortaDesign\Tests;

use PHPUnit\Framework\TestCase;
use PortaDesign\UsersRepository;

final class UsersTest extends TestCase
{
    private string $csvPath;
    private string $jsonOutputPath;

    protected function setUp(): void
    {
        $this->csvPath = __DIR__ . '/Data/users.csv';
        $this->jsonOutputPath = __DIR__ . '/Output/output.json';
    }

    public function testProcessUsersCreatesJson(): void
    {
        $repo = new UsersRepository($this->csvPath, $this->jsonOutputPath);
        $repo->processUsers();

        $this->assertFileExists($this->jsonOutputPath);
    }
}
