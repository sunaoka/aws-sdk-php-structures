<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CapturePaymentIntent;

trait CapturePaymentIntentTrait
{
    /**
     * @param CapturePaymentIntentRequest $args
     * @return CapturePaymentIntentResponse
     */
    public function capturePaymentIntent(CapturePaymentIntentRequest $args)
    {
        $result = parent::capturePaymentIntent($args->toArray());
        return new CapturePaymentIntentResponse($result->toArray());
    }
}
