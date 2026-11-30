<?php

namespace Sunaoka\Aws\Structures\AppMonetization\DeleteThirdPartyCost;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $costId
 */
class DeleteThirdPartyCostRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     costId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
