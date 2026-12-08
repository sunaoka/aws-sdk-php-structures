<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\DeleteBusinessPlanAttachment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $FileName
 * @property string|null $ClientToken
 */
class DeleteBusinessPlanAttachmentRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     FileName: string,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
