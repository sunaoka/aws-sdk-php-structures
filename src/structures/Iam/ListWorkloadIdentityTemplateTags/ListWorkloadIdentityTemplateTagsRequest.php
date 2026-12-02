<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityTemplateTags;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 * @property string|null $Marker
 * @property int<1, 1000>|null $MaxItems
 */
class ListWorkloadIdentityTemplateTagsRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityTemplateArn: string,
     *     Marker?: string|null,
     *     MaxItems?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
