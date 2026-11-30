<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetThirdPartyCost;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $costId
 */
class GetThirdPartyCostRequest extends Request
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
