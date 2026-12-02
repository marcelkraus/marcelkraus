<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TemplateColorTest extends TestCase
{
    private const EXCEPTIONS = [
        // mPDF parses the template's own stylesheet and never sees the theme, so
        // there is no token to bind to. The document's ink is neutral-900, not the
        // site's --color-ink: a second near-black a few shades apart is noise on paper.
        'pdf/curriculum-vitae.html.twig',
    ];

    // Not after a word character, a slash or an ampersand, so neither a fragment
    // in a URL nor an entity such as `&#8211;` counts.
    private const HEX_COLOR = '/(?<![\w\/&])#(?:[0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3,4})\b/i';

    #[DataProvider('templates')]
    public function testATemplateNamesItsColorsByToken(string $template): void
    {
        $source = (string) file_get_contents(self::templateDirectory().'/'.$template);

        self::assertDoesNotMatchRegularExpression(self::HEX_COLOR, $source, "{$template} carries a hex color; use its token.");
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function templates(): iterable
    {
        $directory = self::templateDirectory();
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            $template = substr($file->getPathname(), \strlen($directory) + 1);

            if (!\in_array($template, self::EXCEPTIONS, true)) {
                yield $template => [$template];
            }
        }
    }

    private static function templateDirectory(): string
    {
        return \dirname(__DIR__).'/templates';
    }
}
