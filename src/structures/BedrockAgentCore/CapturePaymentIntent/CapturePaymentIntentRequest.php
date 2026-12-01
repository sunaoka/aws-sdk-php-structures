<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CapturePaymentIntent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $userId
 * @property string|null $agentName
 * @property string $paymentManagerArn
 * @property string $paymentIntentId
 * @property Shapes\PaymentIntentAmount|null $captureAmount
 * @property string|null $clientToken
 */
class CapturePaymentIntentRequest extends Request
{
    /**
     * @param array{
     *     userId?: string|null,
     *     agentName?: string|null,
     *     paymentManagerArn: string,
     *     paymentIntentId: string,
     *     captureAmount?: Shapes\PaymentIntentAmount|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
