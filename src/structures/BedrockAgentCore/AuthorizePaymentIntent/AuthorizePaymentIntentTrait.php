<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent;

trait AuthorizePaymentIntentTrait
{
    /**
     * @param AuthorizePaymentIntentRequest $args
     * @return AuthorizePaymentIntentResponse
     */
    public function authorizePaymentIntent(AuthorizePaymentIntentRequest $args)
    {
        $result = parent::authorizePaymentIntent($args->toArray());
        return new AuthorizePaymentIntentResponse($result->toArray());
    }
}
