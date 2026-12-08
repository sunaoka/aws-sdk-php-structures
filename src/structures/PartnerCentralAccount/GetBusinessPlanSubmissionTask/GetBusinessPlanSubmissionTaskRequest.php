<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanSubmissionTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $TaskId
 */
class GetBusinessPlanSubmissionTaskRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     TaskId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
