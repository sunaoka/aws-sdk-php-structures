<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $InstallCommand
 * @property string|null $BuildCommand
 * @property string|null $RootDirectory
 * @property string|null $OutputDirectory
 */
class AppUpdateBuildConfigRequest extends Shape
{
    /**
     * @param array{
     *     InstallCommand?: string|null,
     *     BuildCommand?: string|null,
     *     RootDirectory?: string|null,
     *     OutputDirectory?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
