<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticContextMetadata\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'STEERING'|'SKILL'|'WORKFLOW' $ContextType
 * @property string $TargetFilePath
 * @property int<1, max>|null $ContextBodySizeBytes
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class AgenticContextMetadata extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     ContextType: 'STEERING'|'SKILL'|'WORKFLOW',
     *     TargetFilePath: string,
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
