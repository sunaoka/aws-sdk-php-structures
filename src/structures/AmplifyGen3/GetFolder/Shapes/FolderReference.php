<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetFolder\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AbsolutePath
 * @property string $RelativePath
 */
class FolderReference extends Shape
{
    /**
     * @param array{
     *     AbsolutePath: string,
     *     RelativePath: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
