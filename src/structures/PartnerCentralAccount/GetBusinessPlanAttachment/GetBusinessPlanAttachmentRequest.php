<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanAttachment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $FileName
 */
class GetBusinessPlanAttachmentRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     FileName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
