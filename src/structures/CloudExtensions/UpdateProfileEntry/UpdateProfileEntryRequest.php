<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property string $profileIdentifier
 * @property string|null $name
 * @property string|null $description
 * @property array<string, Shapes\InterfaceOptions>|null $interfaces
 * @property string|null $executionRole
 * @property Shapes\VersionPolicy|null $versionPolicy
 * @property Shapes\Settings|null $settings
 * @property list<string>|null $approve
 */
class UpdateProfileEntryRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     profileIdentifier: string,
     *     name?: string|null,
     *     description?: string|null,
     *     interfaces?: array<string, Shapes\InterfaceOptions>|null,
     *     executionRole?: string|null,
     *     versionPolicy?: Shapes\VersionPolicy|null,
     *     settings?: Shapes\Settings|null,
     *     approve?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
