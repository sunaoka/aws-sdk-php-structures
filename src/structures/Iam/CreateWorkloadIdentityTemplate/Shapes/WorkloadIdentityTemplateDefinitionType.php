<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $TemplateDefinitionArn
 * @property array<string, WorkloadIdentityReplacementValueEntry>|null $ReplacementValues
 */
class WorkloadIdentityTemplateDefinitionType extends Shape
{
    /**
     * @param array{
     *     TemplateDefinitionArn: string,
     *     ReplacementValues?: array<string, WorkloadIdentityReplacementValueEntry>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
