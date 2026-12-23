<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Model;

use Symfony\Component\HttpKernel\Kernel;

final class SymfonyRelease
{
    /**
     * @return 'dev'|'eol'|'eom'|'stable'
     */
    public static function determineState(?\DateTimeImmutable $now = null): string
    {
        $now ??= new \DateTimeImmutable();

        $eom = \DateTimeImmutable::createFromFormat('d/m/Y', '01/'.Kernel::END_OF_MAINTENANCE);
        $eom = $eom ? $eom->modify('last day of this month') : null;

        $eol = \DateTimeImmutable::createFromFormat('d/m/Y', '01/'.Kernel::END_OF_LIFE);
        $eol = $eol ? $eol->modify('last day of this month') : null;

        return match (true) {
            $eol && $now > $eol => 'eol',
            $eom && $now > $eom => 'eom',
            /* @phpstan-ignore notIdentical.alwaysFalse (depends on the installed Symfony release) */
            '' !== Kernel::EXTRA_VERSION => 'dev',
            default => 'stable',
        };
    }
}
