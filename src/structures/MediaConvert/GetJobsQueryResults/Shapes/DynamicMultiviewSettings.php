<?php

namespace Sunaoka\Aws\Structures\MediaConvert\GetJobsQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 100>|null $BorderWidth
 * @property 'DISABLED'|'ENABLED'|null $Enabled
 * @property list<Rectangle>|null $Regions
 */
class DynamicMultiviewSettings extends Shape
{
    /**
     * @param array{
     *     BorderWidth?: int<0, 100>|null,
     *     Enabled?: 'DISABLED'|'ENABLED'|null,
     *     Regions?: list<Rectangle>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
