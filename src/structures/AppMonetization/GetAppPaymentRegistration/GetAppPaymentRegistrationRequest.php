<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppPaymentRegistration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property 'sandbox'|'live' $scope
 */
class GetAppPaymentRegistrationRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
