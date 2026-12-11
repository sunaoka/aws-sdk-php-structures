<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\GetIngestionStream;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $IngestionStreamId
 */
class GetIngestionStreamRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IngestionStreamId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
