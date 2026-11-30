<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListCustomDomainAssociations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 * @property string|null $customDomainName
 * @property string|null $customDomainCertificateArn
 */
class ListCustomDomainAssociationsRequest extends Request
{
    /**
     * @param array{
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null,
     *     customDomainName?: string|null,
     *     customDomainCertificateArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
