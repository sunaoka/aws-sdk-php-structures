<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DomainAssociationArn
 * @property string $DomainName
 * @property 'CREATING'|'PENDING_CERTIFICATE_VALIDATION'|'PENDING_OWNERSHIP_VALIDATION'|'PENDING_DNS_VALIDATION'|'PENDING_NS_DELEGATION'|'PROVISIONING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED' $DomainStatus
 * @property Routing $Routing
 */
class DomainAssociationSummary extends Shape
{
    /**
     * @param array{
     *     DomainAssociationArn: string,
     *     DomainName: string,
     *     DomainStatus: 'CREATING'|'PENDING_CERTIFICATE_VALIDATION'|'PENDING_OWNERSHIP_VALIDATION'|'PENDING_DNS_VALIDATION'|'PENDING_NS_DELEGATION'|'PROVISIONING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED',
     *     Routing: Routing
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
