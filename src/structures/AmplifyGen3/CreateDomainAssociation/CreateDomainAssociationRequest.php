<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $DomainName
 * @property Shapes\Routing $Routing
 * @property 'ROUTE_53'|'MANUAL'|'NS_DELEGATION' $DnsManagementType
 * @property array<string, string>|null $Tags
 */
class CreateDomainAssociationRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     DomainName: string,
     *     Routing: Shapes\Routing,
     *     DnsManagementType: 'ROUTE_53'|'MANUAL'|'NS_DELEGATION',
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
