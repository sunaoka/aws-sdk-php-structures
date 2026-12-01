<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppBuildConfigRequest|null $BuildConfig
 */
class AppWebConfigRequest extends Shape
{
    /**
     * @param array{BuildConfig?: AppBuildConfigRequest|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
