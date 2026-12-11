<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestTerms\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $type
 * @property string|null $id
 * @property string|null $currencyCode
 * @property string|null $maxTotalChargeAmount
 * @property VariablePaymentTermConfiguration|null $configuration
 * @property list<'AUTO_APPROVE_ON_EXPIRATION'|'WAIT_FOR_APPROVAL'|'AUTO_APPROVE_ON_CREATION'>|null $paymentRequestApprovalStrategies
 */
class VariablePaymentTerm extends Shape
{
    /**
     * @param array{
     *     type?: string|null,
     *     id?: string|null,
     *     currencyCode?: string|null,
     *     maxTotalChargeAmount?: string|null,
     *     configuration?: VariablePaymentTermConfiguration|null,
     *     paymentRequestApprovalStrategies?: list<'AUTO_APPROVE_ON_EXPIRATION'|'WAIT_FOR_APPROVAL'|'AUTO_APPROVE_ON_CREATION'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
