<?php

namespace Sunaoka\Aws\Structures\CODA\GetCapabilityGrant;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CapabilityGrantArn
 */
class GetCapabilityGrantRequest extends Request
{
    /**
     * @param array{CapabilityGrantArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
