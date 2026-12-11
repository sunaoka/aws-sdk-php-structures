<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\DeleteIngestionStream;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $IngestionStreamId
 */
class DeleteIngestionStreamRequest extends Request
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
