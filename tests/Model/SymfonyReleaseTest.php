<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\Model;

use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\Model\SymfonyRelease;
use Symfony\Component\HttpKernel\Kernel;

class SymfonyReleaseTest extends TestCase
{
    public function testUnmaintainedRelease(): void
    {
        static::assertSame('eol', SymfonyRelease::determineState(self::endOfMonth(Kernel::END_OF_LIFE)->modify('+1 day')));
    }

    public function testSecurityFixesOnlyRelease(): void
    {
        $eom = self::endOfMonth(Kernel::END_OF_MAINTENANCE);
        $eol = self::endOfMonth(Kernel::END_OF_LIFE);

        if ($eom >= $eol) {
            static::markTestSkipped('The installed Symfony release is not maintained before it reaches end of life.');
        }

        static::assertSame('eom', SymfonyRelease::determineState($eom->modify('+1 day')));
    }

    public function testMaintainedRelease(): void
    {
        if (str_contains(Kernel::VERSION, 'DEV')) {
            static::markTestSkipped('The installed Symfony release is a development version.');
        }

        static::assertSame('stable', SymfonyRelease::determineState(self::endOfMonth(Kernel::END_OF_MAINTENANCE)->modify('-1 month')));
    }

    private static function endOfMonth(string $monthYear): \DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('d/m/Y', '01/'.$monthYear);
        if (!$date) {
            static::fail(\sprintf('Unable to parse "%s" as a month/year value.', $monthYear));
        }

        return $date->modify('last day of this month');
    }
}
