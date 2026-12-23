<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardMetadata;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $DashboardId
 * @property string|null $Name
 * @property string|null $Description
 * @property 'PUBLISHED'|'SAVED'|null $Status
 * @property string|null $OwnerId
 */
class UpdateAnalyticsDashboardMetadataRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     DashboardId: string,
     *     Name?: string|null,
     *     Description?: string|null,
     *     Status?: 'PUBLISHED'|'SAVED'|null,
     *     OwnerId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
