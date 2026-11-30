<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $name
 * @property string|null $description
 * @property Shapes\ExtensionDefaults|null $extensionDefaults
 * @property array<string, string>|null $tags
 */
class CreateProfileRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name: string,
     *     description?: string|null,
     *     extensionDefaults?: Shapes\ExtensionDefaults|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
