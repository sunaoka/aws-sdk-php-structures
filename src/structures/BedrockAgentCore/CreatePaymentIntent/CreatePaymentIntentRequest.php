<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CreatePaymentIntent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $userId
 * @property string|null $agentName
 * @property string $paymentManagerArn
 * @property string $paymentConnectorId
 * @property Shapes\PaymentIntentCheckoutDetails $checkoutDetails
 * @property 'INSTANT'|'FUTURE'|'SETUP' $captureStrategy
 * @property string|null $clientToken
 */
class CreatePaymentIntentRequest extends Request
{
    /**
     * @param array{
     *     userId?: string|null,
     *     agentName?: string|null,
     *     paymentManagerArn: string,
     *     paymentConnectorId: string,
     *     checkoutDetails: Shapes\PaymentIntentCheckoutDetails,
     *     captureStrategy: 'INSTANT'|'FUTURE'|'SETUP',
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
