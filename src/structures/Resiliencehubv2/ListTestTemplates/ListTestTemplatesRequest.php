<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListTestTemplates;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'AWS'|'SELF'|'CROSS_ACCOUNT'|null $source
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListTestTemplatesRequest extends Request
{
    /**
     * @param array{
     *     source?: 'AWS'|'SELF'|'CROSS_ACCOUNT'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
