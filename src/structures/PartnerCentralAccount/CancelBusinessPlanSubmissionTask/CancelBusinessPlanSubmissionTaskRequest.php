<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\CancelBusinessPlanSubmissionTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string|null $ClientToken
 * @property string $TaskId
 */
class CancelBusinessPlanSubmissionTaskRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     ClientToken?: string|null,
     *     TaskId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
