<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfileEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileIdentifier
 * @property string|null $clientToken
 * @property string $extensionIdentifier
 * @property string|null $name
 * @property string|null $description
 * @property array<string, Shapes\InterfaceOptions>|null $interfaces
 * @property string|null $executionRole
 * @property Shapes\VersionPolicy|null $versionPolicy
 * @property Shapes\Settings|null $settings
 * @property list<string>|null $approve
 * @property array<string, string>|null $tags
 */
class CreateProfileEntryRequest extends Request
{
    /**
     * @param array{
     *     profileIdentifier: string,
     *     clientToken?: string|null,
     *     extensionIdentifier: string,
     *     name?: string|null,
     *     description?: string|null,
     *     interfaces?: array<string, Shapes\InterfaceOptions>|null,
     *     executionRole?: string|null,
     *     versionPolicy?: Shapes\VersionPolicy|null,
     *     settings?: Shapes\Settings|null,
     *     approve?: list<string>|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
