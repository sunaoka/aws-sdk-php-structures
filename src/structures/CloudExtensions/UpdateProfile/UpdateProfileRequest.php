<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property string|null $name
 * @property string|null $description
 * @property Shapes\ExtensionDefaults|null $extensionDefaults
 */
class UpdateProfileRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     name?: string|null,
     *     description?: string|null,
     *     extensionDefaults?: Shapes\ExtensionDefaults|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
