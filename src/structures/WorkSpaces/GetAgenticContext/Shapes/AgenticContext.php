<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'STEERING'|'SKILL'|'WORKFLOW' $ContextType
 * @property string $TargetFilePath
 * @property string|null $ContextBody
 * @property int<1, max>|null $ContextBodySizeBytes
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class AgenticContext extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     ContextType: 'STEERING'|'SKILL'|'WORKFLOW',
     *     TargetFilePath: string,
     *     ContextBody?: string|null,
     *     ContextBodySizeBytes?: int<1, max>|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
