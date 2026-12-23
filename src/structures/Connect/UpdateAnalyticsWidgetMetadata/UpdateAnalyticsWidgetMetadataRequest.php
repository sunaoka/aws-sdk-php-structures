<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetMetadata;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $WidgetId
 * @property string|null $Name
 * @property string|null $Description
 * @property 'PUBLISHED'|'SAVED'|null $Status
 */
class UpdateAnalyticsWidgetMetadataRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     WidgetId: string,
     *     Name?: string|null,
     *     Description?: string|null,
     *     Status?: 'PUBLISHED'|'SAVED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
