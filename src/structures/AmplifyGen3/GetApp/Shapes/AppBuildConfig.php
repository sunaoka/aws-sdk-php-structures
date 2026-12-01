<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $InstallCommand
 * @property string $BuildCommand
 * @property string|null $RootDirectory
 * @property string $OutputDirectory
 */
class AppBuildConfig extends Shape
{
    /**
     * @param array{
     *     InstallCommand: string,
     *     BuildCommand: string,
     *     RootDirectory?: string|null,
     *     OutputDirectory: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
