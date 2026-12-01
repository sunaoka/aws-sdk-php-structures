<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\ListPaymentConnectors\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $paymentConnectorId
 * @property string $name
 * @property 'CoinbaseCDP'|'StripePrivy'|'Stripe'|'PayPal'|'AmazonPay'|'AwsBilling' $type
 * @property 'MANUAL'|'QUICK_CREATE'|null $provisionMode
 * @property 'CREATING'|'UPDATING'|'DELETING'|'READY'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED'|'AWS_MARKETPLACE_SUBSCRIPTION_REQUIRED'|'PENDING_AUTHENTICATION'|'PROVISIONING'|'AUTHENTICATION_EXPIRED'|'AUTHENTICATION_FAILED' $status
 * @property \Aws\Api\DateTimeResult $lastUpdatedAt
 */
class PaymentConnectorSummary extends Shape
{
    /**
     * @param array{
     *     paymentConnectorId: string,
     *     name: string,
     *     type: 'CoinbaseCDP'|'StripePrivy'|'Stripe'|'PayPal'|'AmazonPay'|'AwsBilling',
     *     provisionMode?: 'MANUAL'|'QUICK_CREATE'|null,
     *     status: 'CREATING'|'UPDATING'|'DELETING'|'READY'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED'|'AWS_MARKETPLACE_SUBSCRIPTION_REQUIRED'|'PENDING_AUTHENTICATION'|'PROVISIONING'|'AUTHENTICATION_EXPIRED'|'AUTHENTICATION_FAILED',
     *     lastUpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
