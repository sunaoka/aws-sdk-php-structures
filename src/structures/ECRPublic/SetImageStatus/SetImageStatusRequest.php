<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetImageStatus;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM' $repositoryType
 * @property Shapes\ImageIdentifier $imageId
 * @property 'ACTIVE'|'DEPRECATED' $status
 * @property int<90, 365>|null $deprecationPeriodDays
 */
class SetImageStatusRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType: 'FREE'|'PREMIUM',
     *     imageId: Shapes\ImageIdentifier,
     *     status: 'ACTIVE'|'DEPRECATED',
     *     deprecationPeriodDays?: int<90, 365>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
