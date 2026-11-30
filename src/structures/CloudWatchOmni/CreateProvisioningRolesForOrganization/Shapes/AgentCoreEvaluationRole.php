<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateProvisioningRolesForOrganization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $arn
 */
class AgentCoreEvaluationRole extends Shape
{
    /**
     * @param array{arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
