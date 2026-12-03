<?php

declare(strict_types=1);

namespace SiloKit\Gateway;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the gateway module: `$kit->extension('gateway')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class GatewayExtension implements Extension
{
    public static function name(): string
    {
        return 'gateway';
    }
}
