<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppPaymentRegistration;

trait GetAppPaymentRegistrationTrait
{
    /**
     * @param GetAppPaymentRegistrationRequest $args
     * @return GetAppPaymentRegistrationResponse
     */
    public function getAppPaymentRegistration(GetAppPaymentRegistrationRequest $args)
    {
        $result = parent::getAppPaymentRegistration($args->toArray());
        return new GetAppPaymentRegistrationResponse($result->toArray());
    }
}
