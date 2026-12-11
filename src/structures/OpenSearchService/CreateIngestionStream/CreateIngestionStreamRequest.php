<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $IngestionStreamName
 * @property string $IndexName
 * @property string|null $FailureIndexName
 * @property Shapes\IngestionStreamSource $Source
 * @property string $RoleArn
 * @property list<Shapes\Tag>|null $TagList
 */
class CreateIngestionStreamRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IngestionStreamName: string,
     *     IndexName: string,
     *     FailureIndexName?: string|null,
     *     Source: Shapes\IngestionStreamSource,
     *     RoleArn: string,
     *     TagList?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
