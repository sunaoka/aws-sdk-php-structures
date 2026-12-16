<?php

namespace Sunaoka\Aws\Structures\CODA\DeleteCapability;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $CapabilityArn
 */
class DeleteCapabilityRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     CapabilityArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
