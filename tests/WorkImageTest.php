<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WorkImageTest extends TestCase
{
    // The cells of the works are square and sized for it; another size breaks
    // their grid without any page failing.
    private const SIDE = 640;

    #[DataProvider('images')]
    public function testEveryWorkImageIsASquareOf640(string $image): void
    {
        $size = getimagesize(\dirname(__DIR__).'/public/images/works/'.$image);

        self::assertNotFalse($size, "{$image} is no readable image.");
        self::assertSame([self::SIDE, self::SIDE], [$size[0], $size[1]], "{$image} is not a square of ".self::SIDE.'.');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function images(): iterable
    {
        $works = json_decode((string) file_get_contents(\dirname(__DIR__).'/config/content/works.json'), true, flags: \JSON_THROW_ON_ERROR);

        foreach ($works as $work) {
            yield $work['image'] => [$work['image']];
        }
    }
}
