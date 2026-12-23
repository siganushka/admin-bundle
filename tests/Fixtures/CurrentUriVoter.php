<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\Fixtures;

use Knp\Menu\ItemInterface;
use Knp\Menu\Matcher\Voter\VoterInterface;

final class CurrentUriVoter implements VoterInterface
{
    public function __construct(private readonly string $uri)
    {
    }

    public function matchItem(ItemInterface $item): ?bool
    {
        return $item->getUri() === $this->uri ? true : null;
    }
}
