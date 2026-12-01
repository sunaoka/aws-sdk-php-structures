<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\InitiatePaymentIntent;

trait InitiatePaymentIntentTrait
{
    /**
     * @param InitiatePaymentIntentRequest $args
     * @return InitiatePaymentIntentResponse
     */
    public function initiatePaymentIntent(InitiatePaymentIntentRequest $args)
    {
        $result = parent::initiatePaymentIntent($args->toArray());
        return new InitiatePaymentIntentResponse($result->toArray());
    }
}
