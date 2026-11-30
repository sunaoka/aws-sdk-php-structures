<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryRelatedResources\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property 'CREATING'|'PENDING_CERTIFICATE'|'ACTIVE'|'DELETED'|'DISABLED'|'EXPIRED'|'FAILED'|null $Status
 * @property 'ROOT'|'SUBORDINATE'|null $Type
 * @property 'GENERAL_PURPOSE'|'SHORT_LIVED_CERTIFICATE'|null $UsageMode
 * @property 'FIPS_140_2_LEVEL_2_OR_HIGHER'|'FIPS_140_2_LEVEL_3_OR_HIGHER'|'CCPC_LEVEL_1_OR_HIGHER'|null $KeyStorageSecurityStandard
 * @property string|null $Serial
 * @property \Aws\Api\DateTimeResult|null $NotBefore
 * @property \Aws\Api\DateTimeResult|null $NotAfter
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $LastStateChangeAt
 * @property \Aws\Api\DateTimeResult|null $RestorableUntil
 */
class PrivateCaMetadataCertificateAuthority extends Shape
{
    /**
     * @param array{
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     Status?: 'CREATING'|'PENDING_CERTIFICATE'|'ACTIVE'|'DELETED'|'DISABLED'|'EXPIRED'|'FAILED'|null,
     *     Type?: 'ROOT'|'SUBORDINATE'|null,
     *     UsageMode?: 'GENERAL_PURPOSE'|'SHORT_LIVED_CERTIFICATE'|null,
     *     KeyStorageSecurityStandard?: 'FIPS_140_2_LEVEL_2_OR_HIGHER'|'FIPS_140_2_LEVEL_3_OR_HIGHER'|'CCPC_LEVEL_1_OR_HIGHER'|null,
     *     Serial?: string|null,
     *     NotBefore?: \Aws\Api\DateTimeResult|null,
     *     NotAfter?: \Aws\Api\DateTimeResult|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     LastStateChangeAt?: \Aws\Api\DateTimeResult|null,
     *     RestorableUntil?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
