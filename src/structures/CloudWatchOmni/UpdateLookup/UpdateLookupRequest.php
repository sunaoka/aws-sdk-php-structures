<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateLookup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property string|null $description
 * @property string|null $body
 * @property string|null $queryId
 * @property string|null $kmsKeyArn
 */
class UpdateLookupRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     description?: string|null,
     *     body?: string|null,
     *     queryId?: string|null,
     *     kmsKeyArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
