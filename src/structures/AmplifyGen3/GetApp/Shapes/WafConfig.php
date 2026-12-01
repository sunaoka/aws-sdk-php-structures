<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $WebAclArn
 * @property 'ASSOCIATING'|'ASSOCIATED'|'ASSOCIATION_FAILED'|'DISASSOCIATING'|'DISASSOCIATION_FAILED'|null $WafStatus
 * @property string|null $StatusReason
 * @property 'WEBACL_NOT_FOUND'|'ASSOCIATION_LIMIT_EXCEEDED'|'FIREWALL_UPDATE_TIMEOUT'|'FIREWALL_UPDATE_FAILED'|'INTERNAL_ERROR'|null $StatusReasonCode
 */
class WafConfig extends Shape
{
    /**
     * @param array{
     *     WebAclArn?: string|null,
     *     WafStatus?: 'ASSOCIATING'|'ASSOCIATED'|'ASSOCIATION_FAILED'|'DISASSOCIATING'|'DISASSOCIATION_FAILED'|null,
     *     StatusReason?: string|null,
     *     StatusReasonCode?: 'WEBACL_NOT_FOUND'|'ASSOCIATION_LIMIT_EXCEEDED'|'FIREWALL_UPDATE_TIMEOUT'|'FIREWALL_UPDATE_FAILED'|'INTERNAL_ERROR'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
