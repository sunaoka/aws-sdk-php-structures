<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateAuthority\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $Enabled
 * @property int<1, 5000>|null $ExpirationInDays
 * @property string|null $CustomCname
 * @property 'PUBLIC_READ'|'BUCKET_OWNER_FULL_CONTROL'|null $S3ObjectAcl
 * @property PrivateCaCrlDistributionPointExtensionConfiguration|null $CrlDistributionPointExtensionConfiguration
 * @property 'COMPLETE'|'PARTITIONED'|null $CrlType
 * @property string|null $CustomPath
 */
class PrivateCaCrlConfiguration extends Shape
{
    /**
     * @param array{
     *     Enabled: bool,
     *     ExpirationInDays?: int<1, 5000>|null,
     *     CustomCname?: string|null,
     *     S3ObjectAcl?: 'PUBLIC_READ'|'BUCKET_OWNER_FULL_CONTROL'|null,
     *     CrlDistributionPointExtensionConfiguration?: PrivateCaCrlDistributionPointExtensionConfiguration|null,
     *     CrlType?: 'COMPLETE'|'PARTITIONED'|null,
     *     CustomPath?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
