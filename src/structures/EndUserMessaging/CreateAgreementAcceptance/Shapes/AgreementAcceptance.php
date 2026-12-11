<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\CreateAgreementAcceptance\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $acceptanceId
 * @property string $acceptanceArn
 * @property string $accountId
 * @property string|null $homeRegion
 * @property 'ACCEPTED'|'WITHDRAWN'|'REVOKED' $acceptanceStatus
 * @property string $agreementName
 * @property string $acceptedAgreementVersion
 * @property Agreement|null $agreement
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property list<Tag>|null $tags
 */
class AgreementAcceptance extends Shape
{
    /**
     * @param array{
     *     acceptanceId: string,
     *     acceptanceArn: string,
     *     accountId: string,
     *     homeRegion?: string|null,
     *     acceptanceStatus: 'ACCEPTED'|'WITHDRAWN'|'REVOKED',
     *     agreementName: string,
     *     acceptedAgreementVersion: string,
     *     agreement?: Agreement|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt?: \Aws\Api\DateTimeResult|null,
     *     tags?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
