<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAttachments;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string|null $PlanItemId
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListBusinessPlanAttachmentsRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     PlanItemId?: string|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
