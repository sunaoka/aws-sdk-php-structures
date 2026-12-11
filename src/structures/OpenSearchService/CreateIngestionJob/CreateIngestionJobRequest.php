<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionJob;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property string $IngestionJobName
 * @property string $IndexName
 * @property string|null $FailureIndexName
 * @property Shapes\IngestionJobSource $Source
 * @property list<Shapes\Tag>|null $TagList
 */
class CreateIngestionJobRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IngestionJobName: string,
     *     IndexName: string,
     *     FailureIndexName?: string|null,
     *     Source: Shapes\IngestionJobSource,
     *     TagList?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
