<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\ListTemplateGroupAccessControlEntries\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $GroupDisplayName
 * @property string|null $GroupSecurityIdentifier
 * @property AccessRights|null $AccessRights
 * @property string|null $TemplateArn
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class AccessControlEntrySummary extends Shape
{
    /**
     * @param array{
     *     GroupDisplayName?: string|null,
     *     GroupSecurityIdentifier?: string|null,
     *     AccessRights?: AccessRights|null,
     *     TemplateArn?: string|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
