<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetOneTimePrice;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $oneTimePriceId
 * @property 'sandbox'|'live' $scope
 */
class GetOneTimePriceRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     oneTimePriceId: string,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
