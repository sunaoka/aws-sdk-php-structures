<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<PaymentLineItem>|null $lineItems
 * @property PaymentIntentAmount $totalAmount
 * @property PaymentIntentAmountBreakdown|null $amountBreakdown
 * @property 'EXACT'|'UPTO'|null $amountMode
 * @property string|null $returnUrl
 * @property string|null $referenceId
 * @property Merchant $merchant
 */
class PaymentIntentCheckoutDetails extends Shape
{
    /**
     * @param array{
     *     lineItems?: list<PaymentLineItem>|null,
     *     totalAmount: PaymentIntentAmount,
     *     amountBreakdown?: PaymentIntentAmountBreakdown|null,
     *     amountMode?: 'EXACT'|'UPTO'|null,
     *     returnUrl?: string|null,
     *     referenceId?: string|null,
     *     merchant: Merchant
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
