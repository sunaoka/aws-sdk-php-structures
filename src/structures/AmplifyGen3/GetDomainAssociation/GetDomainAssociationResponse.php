<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDomainAssociation;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DomainAssociationArn
 * @property string $DomainName
 * @property string $AppName
 * @property Shapes\Routing $Routing
 * @property 'ROUTE_53'|'MANUAL'|'NS_DELEGATION' $DnsManagementType
 * @property 'CREATING'|'PENDING_CERTIFICATE_VALIDATION'|'PENDING_OWNERSHIP_VALIDATION'|'PENDING_DNS_VALIDATION'|'PENDING_NS_DELEGATION'|'PROVISIONING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED' $DomainStatus
 * @property 'CERTIFICATE_VALIDATION_TIMEOUT'|'DNS_VALIDATION_TIMEOUT'|'OWNERSHIP_VALIDATION_TIMEOUT'|'NS_DELEGATION_TIMEOUT'|'CAA_RECORD_BLOCKED'|'ALIAS_NOT_FOUND'|'CLOUDFRONT_LIMIT_EXCEEDED'|'CERTIFICATE_ISSUANCE_FAILED'|'CLOUDFRONT_CONFIGURATION_FAILED'|'CLOUDFRONT_UPDATE_FAILED'|'CLOUDFRONT_CLEANUP_FAILED'|'INTERNAL_ERROR'|null $StatusReasonCode
 * @property string|null $StatusMessage
 * @property 'PENDING_VERIFICATION'|'VERIFIED'|'FAILED'|null $OwnershipVerificationStatus
 * @property 'PENDING_VERIFICATION'|'ISSUED'|'FAILED'|null $CertificateStatus
 * @property list<Shapes\DnsRecord> $DnsRecords
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class GetDomainAssociationResponse extends Response
{
}
