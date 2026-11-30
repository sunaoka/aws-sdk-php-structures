<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryRelatedResources\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property string|null $DomainName
 * @property string|null $Serial
 * @property \Aws\Api\DateTimeResult|null $NotAfter
 * @property 'PENDING_VALIDATION'|'ISSUED'|'INACTIVE'|'EXPIRED'|'VALIDATION_TIMED_OUT'|'REVOKED'|'FAILED'|null $Status
 * @property 'IMPORTED'|'AMAZON_ISSUED'|'PRIVATE'|null $Type
 * @property int<0, max>|null $InUseByCount
 * @property 'ELIGIBLE'|'INELIGIBLE'|null $RenewalEligibility
 * @property AcmRenewalSummary|null $RenewalSummary
 * @property AcmMetadataCertificateOptions|null $Options
 * @property AcmUpdateSummary|null $UpdateSummary
 * @property 'AWS_MANAGED'|'ACME'|'CUSTOMER_PROVIDED'|null $CertificateKeyPairOrigin
 * @property 'CLOUDFRONT'|null $ManagedBy
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $IssuedAt
 * @property \Aws\Api\DateTimeResult|null $ImportedAt
 * @property \Aws\Api\DateTimeResult|null $RevokedAt
 * @property 'UNSPECIFIED'|'KEY_COMPROMISE'|'CA_COMPROMISE'|'AFFILIATION_CHANGED'|'SUPERCEDED'|'SUPERSEDED'|'CESSATION_OF_OPERATION'|'CERTIFICATE_HOLD'|'REMOVE_FROM_CRL'|'PRIVILEGE_WITHDRAWN'|'A_A_COMPROMISE'|null $RevocationReason
 * @property string|null $CertificateAuthorityArn
 * @property string|null $AcmeEndpointArn
 * @property string|null $AcmeAccountId
 */
class AcmMetadataCertificate extends Shape
{
    /**
     * @param array{
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     DomainName?: string|null,
     *     Serial?: string|null,
     *     NotAfter?: \Aws\Api\DateTimeResult|null,
     *     Status?: 'PENDING_VALIDATION'|'ISSUED'|'INACTIVE'|'EXPIRED'|'VALIDATION_TIMED_OUT'|'REVOKED'|'FAILED'|null,
     *     Type?: 'IMPORTED'|'AMAZON_ISSUED'|'PRIVATE'|null,
     *     InUseByCount?: int<0, max>|null,
     *     RenewalEligibility?: 'ELIGIBLE'|'INELIGIBLE'|null,
     *     RenewalSummary?: AcmRenewalSummary|null,
     *     Options?: AcmMetadataCertificateOptions|null,
     *     UpdateSummary?: AcmUpdateSummary|null,
     *     CertificateKeyPairOrigin?: 'AWS_MANAGED'|'ACME'|'CUSTOMER_PROVIDED'|null,
     *     ManagedBy?: 'CLOUDFRONT'|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     IssuedAt?: \Aws\Api\DateTimeResult|null,
     *     ImportedAt?: \Aws\Api\DateTimeResult|null,
     *     RevokedAt?: \Aws\Api\DateTimeResult|null,
     *     RevocationReason?: 'UNSPECIFIED'|'KEY_COMPROMISE'|'CA_COMPROMISE'|'AFFILIATION_CHANGED'|'SUPERCEDED'|'SUPERSEDED'|'CESSATION_OF_OPERATION'|'CERTIFICATE_HOLD'|'REMOVE_FROM_CRL'|'PRIVILEGE_WITHDRAWN'|'A_A_COMPROMISE'|null,
     *     CertificateAuthorityArn?: string|null,
     *     AcmeEndpointArn?: string|null,
     *     AcmeAccountId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
