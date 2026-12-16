<?php

namespace Sunaoka\Aws\Structures\CODA\GetCapability;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CapabilityArn
 */
class GetCapabilityRequest extends Request
{
    /**
     * @param array{CapabilityArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
