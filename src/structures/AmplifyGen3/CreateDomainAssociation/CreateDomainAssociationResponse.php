<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDomainAssociation;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DomainAssociationArn
 * @property 'CREATING'|'PENDING_CERTIFICATE_VALIDATION'|'PENDING_OWNERSHIP_VALIDATION'|'PENDING_DNS_VALIDATION'|'PENDING_NS_DELEGATION'|'PROVISIONING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED' $DomainStatus
 * @property list<Shapes\DnsRecord> $DnsRecords
 */
class CreateDomainAssociationResponse extends Response
{
}
