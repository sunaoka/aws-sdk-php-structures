<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateAppPaymentRegistration;

trait UpdateAppPaymentRegistrationTrait
{
    /**
     * @param UpdateAppPaymentRegistrationRequest $args
     * @return UpdateAppPaymentRegistrationResponse
     */
    public function updateAppPaymentRegistration(UpdateAppPaymentRegistrationRequest $args)
    {
        $result = parent::updateAppPaymentRegistration($args->toArray());
        return new UpdateAppPaymentRegistrationResponse($result->toArray());
    }
}
