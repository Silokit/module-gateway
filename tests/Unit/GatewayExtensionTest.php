<?php

declare(strict_types=1);

namespace SiloKit\Gateway\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SiloKit\Gateway\GatewayExtension;

final class GatewayExtensionTest extends TestCase
{
    public function testRegistryNameMatchesTheManifest(): void
    {
        $manifest = json_decode((string) file_get_contents(\dirname(__DIR__, 2) . '/silokit-module.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame($manifest['name'], GatewayExtension::name(), 'Core refuses an extension whose name differs from its manifest');
    }
}
