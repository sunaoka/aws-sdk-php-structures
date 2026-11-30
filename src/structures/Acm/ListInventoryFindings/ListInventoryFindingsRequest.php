<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryFindings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateIdentifier
 * @property 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|null $Severity
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListInventoryFindingsRequest extends Request
{
    /**
     * @param array{
     *     CertificateIdentifier: string,
     *     Severity?: 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
