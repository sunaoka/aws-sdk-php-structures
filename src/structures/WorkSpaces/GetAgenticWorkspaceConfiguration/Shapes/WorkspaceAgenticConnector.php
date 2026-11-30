<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticWorkspaceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 */
class WorkspaceAgenticConnector extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
