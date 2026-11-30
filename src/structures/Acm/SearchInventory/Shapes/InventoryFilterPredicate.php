<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Identifier
 * @property 'X509_CERTIFICATE'|null $MaterialType
 * @property string|null $AccountId
 * @property string|null $Region
 * @property 'AMAZON_ISSUED'|'PRIVATE_CA_ISSUED'|'IMPORTED'|'EXTERNAL'|'PRIVATE_CA_DIRECT'|null $IssuanceType
 * @property 'RSA_1024'|'RSA_2048'|'RSA_3072'|'RSA_4096'|'EC_prime256v1'|'EC_secp384r1'|'EC_secp521r1'|'ED25519'|'ED448'|'OTHER'|null $KeyAlgorithm
 * @property 'IN_USE'|'NOT_IN_USE'|null $UsageStatus
 * @property string|null $Issuer
 * @property DomainPredicate|null $Domain
 * @property InventoryTimeRange|null $NotAfter
 * @property 'ACM_CERTIFICATE'|'PCA_CERTIFICATE'|'PCA_CERTIFICATE_AUTHORITY'|null $RelatedResourceType
 * @property 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|'HEALTHY'|'NOT_APPLICABLE'|'NOT_EVALUATED'|null $HighestFindingSeverity
 * @property AcmCertificateArnPredicate|null $AcmCertificateArn
 * @property string|null $PcaCertificateArn
 * @property PrivateCaCertificateAuthorityArnPredicate|null $PcaCertificateAuthorityArn
 * @property string|null $IssuerWords
 * @property string|null $SignatureAlgorithm
 */
class InventoryFilterPredicate extends Shape
{
    /**
     * @param array{
     *     Identifier?: string|null,
     *     MaterialType?: 'X509_CERTIFICATE'|null,
     *     AccountId?: string|null,
     *     Region?: string|null,
     *     IssuanceType?: 'AMAZON_ISSUED'|'PRIVATE_CA_ISSUED'|'IMPORTED'|'EXTERNAL'|'PRIVATE_CA_DIRECT'|null,
     *     KeyAlgorithm?: 'RSA_1024'|'RSA_2048'|'RSA_3072'|'RSA_4096'|'EC_prime256v1'|'EC_secp384r1'|'EC_secp521r1'|'ED25519'|'ED448'|'OTHER'|null,
     *     UsageStatus?: 'IN_USE'|'NOT_IN_USE'|null,
     *     Issuer?: string|null,
     *     Domain?: DomainPredicate|null,
     *     NotAfter?: InventoryTimeRange|null,
     *     RelatedResourceType?: 'ACM_CERTIFICATE'|'PCA_CERTIFICATE'|'PCA_CERTIFICATE_AUTHORITY'|null,
     *     HighestFindingSeverity?: 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|'HEALTHY'|'NOT_APPLICABLE'|'NOT_EVALUATED'|null,
     *     AcmCertificateArn?: AcmCertificateArnPredicate|null,
     *     PcaCertificateArn?: string|null,
     *     PcaCertificateAuthorityArn?: PrivateCaCertificateAuthorityArnPredicate|null,
     *     IssuerWords?: string|null,
     *     SignatureAlgorithm?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
