<?php declare(strict_types=1);
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunTestsInParallel;
use PHPUnit\Framework\TestCase;

#[RunTestsInParallel]
final class TemplateTest extends TestCase
{
    public static function templates(): array
    {
        $data = [];

        foreach (glob(__DIR__ . '/../templates/*.html') as $file) {
            $data[basename($file)] = [$file];
        }

        return $data;
    }

    #[DataProvider('templates')]
    public function testTemplateCanBeRendered(string $file): void
    {
        // ...
    }
}
