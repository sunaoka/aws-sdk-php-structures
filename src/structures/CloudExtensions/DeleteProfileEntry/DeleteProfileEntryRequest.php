<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\DeleteProfileEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property string $profileIdentifier
 */
class DeleteProfileEntryRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     profileIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
