<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateDnsSetupUrl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SubdomainPrefix
 */
class DnsSetupTracking extends Shape
{
    /**
     * @param array{SubdomainPrefix: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
