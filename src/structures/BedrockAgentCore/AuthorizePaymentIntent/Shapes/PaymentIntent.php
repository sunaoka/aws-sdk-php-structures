<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $paymentIntentId
 * @property string $paymentManagerArn
 * @property int<1, max> $version
 * @property 'BUYER_APPROVAL_REQUIRED'|'BUYER_APPROVAL_IN_PROGRESS'|'BUYER_APPROVAL_CONFIRMED'|'BUYER_APPROVAL_REJECTED'|'BUYER_APPROVAL_EXPIRED' $buyerApprovalStatus
 * @property string $paymentConnectorId
 * @property PaymentIntentCheckoutDetails $checkoutDetails
 * @property 'CREATED'|'INITIATED'|'AUTHORIZED'|'PARTIALLY_CAPTURED'|'CAPTURED'|'FAILED'|'CANCELLED'|'SAVE_PENDING'|'SAVED'|'SAVE_FAILED'|'REAUTH_REQUIRED'|'PAYMENT_DECLINED' $status
 * @property 'INSTANT'|'FUTURE'|'SETUP'|null $captureStrategy
 * @property PaymentIntentAmount|null $authorizedAmount
 * @property PaymentIntentAmount|null $capturedAmount
 * @property string|null $partnerIntentReference
 * @property string|null $partnerAuthorizationReference
 * @property list<Capture>|null $captures
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class PaymentIntent extends Shape
{
    /**
     * @param array{
     *     paymentIntentId: string,
     *     paymentManagerArn: string,
     *     version: int<1, max>,
     *     buyerApprovalStatus: 'BUYER_APPROVAL_REQUIRED'|'BUYER_APPROVAL_IN_PROGRESS'|'BUYER_APPROVAL_CONFIRMED'|'BUYER_APPROVAL_REJECTED'|'BUYER_APPROVAL_EXPIRED',
     *     paymentConnectorId: string,
     *     checkoutDetails: PaymentIntentCheckoutDetails,
     *     status: 'CREATED'|'INITIATED'|'AUTHORIZED'|'PARTIALLY_CAPTURED'|'CAPTURED'|'FAILED'|'CANCELLED'|'SAVE_PENDING'|'SAVED'|'SAVE_FAILED'|'REAUTH_REQUIRED'|'PAYMENT_DECLINED',
     *     captureStrategy?: 'INSTANT'|'FUTURE'|'SETUP'|null,
     *     authorizedAmount?: PaymentIntentAmount|null,
     *     capturedAmount?: PaymentIntentAmount|null,
     *     partnerIntentReference?: string|null,
     *     partnerAuthorizationReference?: string|null,
     *     captures?: list<Capture>|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
