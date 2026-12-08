<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAttachmentImportTasks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Arn
 * @property string $Catalog
 * @property string $TaskId
 * @property 'IN_PROGRESS'|'SUCCEEDED'|'FAILED'|'CANCELED' $Status
 * @property string $FileName
 * @property string|null $PlanItemId
 * @property \Aws\Api\DateTimeResult $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 * @property list<BusinessPlanErrorDetail>|null $ErrorDetailList
 */
class BusinessPlanAttachmentImportTask extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Arn: string,
     *     Catalog: string,
     *     TaskId: string,
     *     Status: 'IN_PROGRESS'|'SUCCEEDED'|'FAILED'|'CANCELED',
     *     FileName: string,
     *     PlanItemId?: string|null,
     *     StartedAt: \Aws\Api\DateTimeResult,
     *     EndedAt?: \Aws\Api\DateTimeResult|null,
     *     ErrorDetailList?: list<BusinessPlanErrorDetail>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
