<?php

namespace Sunaoka\Aws\Structures\SesV2\CreateDnsSetupUrl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $LogoUrl
 * @property string|null $CertificateUrl
 */
class DnsSetupBimi extends Shape
{
    /**
     * @param array{
     *     LogoUrl: string,
     *     CertificateUrl?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
