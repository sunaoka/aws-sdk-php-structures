<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $requirementId
 * @property string $description
 * @property 'met'|'partial'|'not_met'|'not_applicable'|'unable_to_assess' $status
 * @property StatusOverride|null $statusOverride
 * @property string|null $rationale
 * @property string|null $taskId
 */
class RequirementStatus extends Shape
{
    /**
     * @param array{
     *     requirementId: string,
     *     description: string,
     *     status: 'met'|'partial'|'not_met'|'not_applicable'|'unable_to_assess',
     *     statusOverride?: StatusOverride|null,
     *     rationale?: string|null,
     *     taskId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
