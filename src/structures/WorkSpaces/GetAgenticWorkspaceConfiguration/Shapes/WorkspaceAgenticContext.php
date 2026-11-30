<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticWorkspaceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property 'STEERING'|'SKILL'|'WORKFLOW' $ContextType
 * @property string $FileName
 */
class WorkspaceAgenticContext extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     ContextType: 'STEERING'|'SKILL'|'WORKFLOW',
     *     FileName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
