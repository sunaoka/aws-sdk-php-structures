<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property string|null $extensionVersion
 */
class GetExtensionRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     extensionVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
