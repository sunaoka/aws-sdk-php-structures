<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateDirectoryRegistration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DirectoryId
 * @property string|null $ClientToken
 * @property array<string, string>|null $Tags
 */
class CreateDirectoryRegistrationRequest extends Request
{
    /**
     * @param array{
     *     DirectoryId: string,
     *     ClientToken?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
