<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForAccount\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DomainName
 * @property string $AppName
 * @property 'CREATING'|'PENDING_CERTIFICATE_VALIDATION'|'PENDING_OWNERSHIP_VALIDATION'|'PENDING_DNS_VALIDATION'|'PENDING_NS_DELEGATION'|'PROVISIONING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED' $DomainStatus
 * @property Routing $Routing
 */
class DomainAssociationAccountSummary extends Shape
{
    /**
     * @param array{
     *     DomainName: string,
     *     AppName: string,
     *     DomainStatus: 'CREATING'|'PENDING_CERTIFICATE_VALIDATION'|'PENDING_OWNERSHIP_VALIDATION'|'PENDING_DNS_VALIDATION'|'PENDING_NS_DELEGATION'|'PROVISIONING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED',
     *     Routing: Routing
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
