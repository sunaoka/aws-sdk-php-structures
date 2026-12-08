<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\StartBusinessPlanAttachmentImportTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $FileUrl
 * @property string|null $PlanItemId
 * @property string|null $ClientToken
 */
class StartBusinessPlanAttachmentImportTaskRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     FileUrl: string,
     *     PlanItemId?: string|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
