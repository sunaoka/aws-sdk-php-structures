<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CreatePaymentIntent;

trait CreatePaymentIntentTrait
{
    /**
     * @param CreatePaymentIntentRequest $args
     * @return CreatePaymentIntentResponse
     */
    public function createPaymentIntent(CreatePaymentIntentRequest $args)
    {
        $result = parent::createPaymentIntent($args->toArray());
        return new CreatePaymentIntentResponse($result->toArray());
    }
}
