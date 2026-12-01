<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CancelPaymentIntent;

trait CancelPaymentIntentTrait
{
    /**
     * @param CancelPaymentIntentRequest $args
     * @return CancelPaymentIntentResponse
     */
    public function cancelPaymentIntent(CancelPaymentIntentRequest $args)
    {
        $result = parent::cancelPaymentIntent($args->toArray());
        return new CancelPaymentIntentResponse($result->toArray());
    }
}
