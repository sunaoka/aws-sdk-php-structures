<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateAppPaymentRegistration;

trait CreateAppPaymentRegistrationTrait
{
    /**
     * @param CreateAppPaymentRegistrationRequest $args
     * @return CreateAppPaymentRegistrationResponse
     */
    public function createAppPaymentRegistration(CreateAppPaymentRegistrationRequest $args)
    {
        $result = parent::createAppPaymentRegistration($args->toArray());
        return new CreateAppPaymentRegistrationResponse($result->toArray());
    }
}
