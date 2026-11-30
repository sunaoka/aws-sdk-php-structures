<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateSubscriptionCheckoutSession;

trait CreateSubscriptionCheckoutSessionTrait
{
    /**
     * @param CreateSubscriptionCheckoutSessionRequest $args
     * @return CreateSubscriptionCheckoutSessionResponse
     */
    public function createSubscriptionCheckoutSession(CreateSubscriptionCheckoutSessionRequest $args)
    {
        $result = parent::createSubscriptionCheckoutSession($args->toArray());
        return new CreateSubscriptionCheckoutSessionResponse($result->toArray());
    }
}
