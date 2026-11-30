<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutCustomCharges;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $userId
 * @property list<Shapes\CustomCharge> $charges
 * @property 'sandbox'|'live' $scope
 */
class PutCustomChargesRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     userId: string,
     *     charges: list<Shapes\CustomCharge>,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
