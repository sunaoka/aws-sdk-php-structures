<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListTestTemplateVersions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $testTemplateArn
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListTestTemplateVersionsRequest extends Request
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
