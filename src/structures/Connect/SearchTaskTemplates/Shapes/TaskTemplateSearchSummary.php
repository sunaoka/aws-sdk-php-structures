<?php

namespace Sunaoka\Aws\Structures\Connect\SearchTaskTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Arn
 * @property string|null $InstanceId
 * @property string $Name
 * @property string|null $Description
 * @property 'ACTIVE'|'INACTIVE'|null $Status
 * @property string|null $ContactFlowId
 * @property string|null $SelfAssignFlowId
 * @property list<TaskTemplateField>|null $Fields
 * @property array<string, string>|null $Tags
 * @property \Aws\Api\DateTimeResult|null $LastModifiedTime
 * @property \Aws\Api\DateTimeResult|null $CreatedTime
 */
class TaskTemplateSearchSummary extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Arn: string,
     *     InstanceId?: string|null,
     *     Name: string,
     *     Description?: string|null,
     *     Status?: 'ACTIVE'|'INACTIVE'|null,
     *     ContactFlowId?: string|null,
     *     SelfAssignFlowId?: string|null,
     *     Fields?: list<TaskTemplateField>|null,
     *     Tags?: array<string, string>|null,
     *     LastModifiedTime?: \Aws\Api\DateTimeResult|null,
     *     CreatedTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
