<?php

declare(strict_types=1);

namespace MartinKup\OptimizationAdvisorBundle\Tests\DataCollector;

use MartinKup\OptimizationAdvisorBundle\DataCollector\OptimizationAdvisorDataCollector;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use ReflectionParameter;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

#[CoversClass(OptimizationAdvisorDataCollector::class)]
#[Group('unit')]
final class EventDispatcherInterfaceAutowiringTest extends TestCase
{
    public function testCollectorUsesContractsEventDispatcherInterface(): void
    {
        $constructor = new ReflectionParameter(
            [OptimizationAdvisorDataCollector::class, '__construct'],
            'eventDispatcher',
        );

        self::assertSame(EventDispatcherInterface::class, $constructor->getType()?->getName());
    }
}
