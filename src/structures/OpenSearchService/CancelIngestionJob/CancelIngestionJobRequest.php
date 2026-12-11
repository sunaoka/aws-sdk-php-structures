<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CancelIngestionJob;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $IngestionJobId
 */
class CancelIngestionJobRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IngestionJobId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
