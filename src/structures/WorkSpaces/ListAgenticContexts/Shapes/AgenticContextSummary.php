<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticContexts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'STEERING'|'SKILL'|'WORKFLOW' $ContextType
 */
class AgenticContextSummary extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     ContextType: 'STEERING'|'SKILL'|'WORKFLOW'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
