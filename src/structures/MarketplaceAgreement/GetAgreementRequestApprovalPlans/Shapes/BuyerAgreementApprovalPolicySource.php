<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\GetAgreementRequestApprovalPlans\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $approvalPolicyId
 * @property int<1, max>|null $approvalPolicyRevision
 * @property list<BuyerAgreementApprovalPolicyRule> $matchedRules
 */
class BuyerAgreementApprovalPolicySource extends Shape
{
    /**
     * @param array{
     *     approvalPolicyId: string,
     *     approvalPolicyRevision?: int<1, max>|null,
     *     matchedRules: list<BuyerAgreementApprovalPolicyRule>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
