<?php

namespace Tests\Architecture;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The same rule as deptrac.yaml, without extra tools: a module may import
 * only its own classes and the Api namespace of other modules.
 */
final class ModuleBoundariesTest extends TestCase
{
    private const MODULES = ['Sales', 'Billing', 'Dictionaries'];

    /** @return iterable<string, array{string, string}> */
    public static function moduleFiles(): iterable
    {
        foreach (self::MODULES as $module) {
            $dir = new \RecursiveDirectoryIterator(__DIR__."/../../src/{$module}", \FilesystemIterator::SKIP_DOTS);
            foreach (new \RecursiveIteratorIterator($dir) as $file) {
                if ($file->getExtension() === 'php') {
                    yield $file->getPathname() => [$module, $file->getPathname()];
                }
            }
        }
    }

    #[DataProvider('moduleFiles')]
    public function test_module_uses_only_public_api_of_other_modules(string $module, string $path): void
    {
        preg_match_all('/^use\s+App\\\\(\w+)\\\\(\w+)/m', (string) file_get_contents($path), $imports, PREG_SET_ORDER);

        $violations = [];
        foreach ($imports as [$line, $otherModule, $subNamespace]) {
            if ($otherModule !== $module && in_array($otherModule, self::MODULES, true) && $subNamespace !== 'Api') {
                $violations[] = $line;
            }
        }

        self::assertSame([], $violations, sprintf('%s (module %s) imports internals of other modules', basename($path), $module));
    }
}
