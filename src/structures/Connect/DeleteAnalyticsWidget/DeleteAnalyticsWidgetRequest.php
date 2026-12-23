<?php

namespace Sunaoka\Aws\Structures\Connect\DeleteAnalyticsWidget;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $WidgetId
 */
class DeleteAnalyticsWidgetRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     WidgetId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
