<?php

namespace Sunaoka\Aws\Structures\MediaLive\BatchUpdateSchedule\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Name
 * @property string|null $PasswordParam
 * @property string $Url
 * @property string|null $Username
 */
class MotionGraphicsOverlayActivateSettings extends Shape
{
    /**
     * @param array{
     *     Name: string,
     *     PasswordParam?: string|null,
     *     Url: string,
     *     Username?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
