<?php

namespace Sunaoka\Aws\Structures\MediaLive\RestartChannelPipelines\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DISABLED'|'ENABLED'|null $MotionGraphicsInsertion
 * @property MotionGraphicsSettings $MotionGraphicsSettings
 * @property list<MotionGraphicsOverlay>|null $MotionGraphicsOverlays
 */
class MotionGraphicsConfiguration extends Shape
{
    /**
     * @param array{
     *     MotionGraphicsInsertion?: 'DISABLED'|'ENABLED'|null,
     *     MotionGraphicsSettings: MotionGraphicsSettings,
     *     MotionGraphicsOverlays?: list<MotionGraphicsOverlay>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
