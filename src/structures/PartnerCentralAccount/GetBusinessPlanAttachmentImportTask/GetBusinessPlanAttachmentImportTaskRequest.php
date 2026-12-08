<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanAttachmentImportTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $TaskId
 */
class GetBusinessPlanAttachmentImportTaskRequest extends Request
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
