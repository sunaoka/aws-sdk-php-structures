<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\AuthorizePaymentIntent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $captureId
 * @property PaymentIntentAmount $captureAmount
 * @property 'CAPTURE_PENDING'|'CAPTURED'|'FAILED' $status
 * @property string|null $partnerCaptureReference
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class Capture extends Shape
{
    /**
     * @param array{
     *     captureId: string,
     *     captureAmount: PaymentIntentAmount,
     *     status: 'CAPTURE_PENDING'|'CAPTURED'|'FAILED',
     *     partnerCaptureReference?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
