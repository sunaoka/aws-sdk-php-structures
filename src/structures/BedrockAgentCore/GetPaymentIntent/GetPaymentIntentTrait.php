<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\GetPaymentIntent;

trait GetPaymentIntentTrait
{
    /**
     * @param GetPaymentIntentRequest $args
     * @return GetPaymentIntentResponse
     */
    public function getPaymentIntent(GetPaymentIntentRequest $args)
    {
        $result = parent::getPaymentIntent($args->toArray());
        return new GetPaymentIntentResponse($result->toArray());
    }
}
