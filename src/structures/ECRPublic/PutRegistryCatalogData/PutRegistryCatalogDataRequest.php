<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutRegistryCatalogData;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $displayName
 * @property string|null $description
 * @property string|resource|\Psr\Http\Message\StreamInterface|null $logoImageBlob
 */
class PutRegistryCatalogDataRequest extends Request
{
    /**
     * @param array{
     *     displayName?: string|null,
     *     description?: string|null,
     *     logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
