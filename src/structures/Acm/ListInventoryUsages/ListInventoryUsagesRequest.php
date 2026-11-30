<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateIdentifier
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListInventoryUsagesRequest extends Request
{
    /**
     * @param array{
     *     CertificateIdentifier: string,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
