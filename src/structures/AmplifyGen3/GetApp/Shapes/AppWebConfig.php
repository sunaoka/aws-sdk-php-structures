<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppBuildConfig $BuildConfig
 */
class AppWebConfig extends Shape
{
    /**
     * @param array{BuildConfig: AppBuildConfig} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
