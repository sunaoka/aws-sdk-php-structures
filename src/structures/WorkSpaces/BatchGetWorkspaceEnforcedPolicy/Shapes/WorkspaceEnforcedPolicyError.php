<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetWorkspaceEnforcedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $PolicyId
 * @property 'NOT_FOUND' $ErrorCode
 * @property string $Message
 */
class WorkspaceEnforcedPolicyError extends Shape
{
    /**
     * @param array{
     *     PolicyId: string,
     *     ErrorCode: 'NOT_FOUND',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
