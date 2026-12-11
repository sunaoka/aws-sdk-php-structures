<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\UpdateAgreementAcceptance\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $agreementName
 * @property string $agreementVersion
 * @property string|null $agreementUrl
 * @property 'ACTIVE'|'INACTIVE'|'ARCHIVED' $agreementStatus
 * @property \Aws\Api\DateTimeResult|null $archivedAt
 * @property \Aws\Api\DateTimeResult|null $effectiveAt
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 */
class Agreement extends Shape
{
    /**
     * @param array{
     *     agreementName: string,
     *     agreementVersion: string,
     *     agreementUrl?: string|null,
     *     agreementStatus: 'ACTIVE'|'INACTIVE'|'ARCHIVED',
     *     archivedAt?: \Aws\Api\DateTimeResult|null,
     *     effectiveAt?: \Aws\Api\DateTimeResult|null,
     *     expiresAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
