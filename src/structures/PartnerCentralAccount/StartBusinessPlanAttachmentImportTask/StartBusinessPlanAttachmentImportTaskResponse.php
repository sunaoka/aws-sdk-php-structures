<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\StartBusinessPlanAttachmentImportTask;

use Sunaoka\Aws\Structures\Response;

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
 * @property list<Shapes\BusinessPlanErrorDetail>|null $ErrorDetailList
 */
class StartBusinessPlanAttachmentImportTaskResponse extends Response
{
}
