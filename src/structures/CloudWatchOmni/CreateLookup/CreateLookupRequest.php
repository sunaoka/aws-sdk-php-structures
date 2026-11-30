<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateLookup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property string|null $description
 * @property string|null $body
 * @property string|null $queryId
 * @property string|null $kmsKeyArn
 * @property array<string, string>|null $tags
 * @property string|null $clientToken
 */
class CreateLookupRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     description?: string|null,
     *     body?: string|null,
     *     queryId?: string|null,
     *     kmsKeyArn?: string|null,
     *     tags?: array<string, string>|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
