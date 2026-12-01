<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppUpdateBuildConfigRequest|null $BuildConfig
 */
class AppUpdateWebConfigRequest extends Shape
{
    /**
     * @param array{BuildConfig?: AppUpdateBuildConfigRequest|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
