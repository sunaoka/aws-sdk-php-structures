<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\StartBusinessPlanSubmissionTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string|null $ClientToken
 */
class StartBusinessPlanSubmissionTaskRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
