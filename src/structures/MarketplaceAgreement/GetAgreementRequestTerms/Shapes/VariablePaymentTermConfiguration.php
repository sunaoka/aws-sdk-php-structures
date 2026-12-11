<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AUTO_APPROVE_ON_EXPIRATION'|'WAIT_FOR_APPROVAL'|'AUTO_APPROVE_ON_CREATION' $paymentRequestApprovalStrategy
 * @property string|null $expirationDuration
 */
class VariablePaymentTermConfiguration extends Shape
{
    /**
     * @param array{
     *     paymentRequestApprovalStrategy: 'AUTO_APPROVE_ON_EXPIRATION'|'WAIT_FOR_APPROVAL'|'AUTO_APPROVE_ON_CREATION',
     *     expirationDuration?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
