<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $name
 * @property string $arn
 * @property string $profileId
 * @property string $profileName
 * @property string $extensionId
 * @property string $extensionDisplayName
 * @property Shapes\VersionPolicy|null $versionPolicy
 * @property string|null $resolvedVersion
 * @property string|null $latestVersion
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $executionRole
 * @property string|null $description
 * @property Shapes\Settings|null $effectiveSettings
 * @property array<string, Shapes\CapabilityDefinition>|null $approvedCapabilities
 * @property Shapes\ExtensionDefaults|null $inherited
 * @property array<string, Shapes\InterfaceOptions>|null $interfaces
 */
class UpdateProfileEntryResponse extends Response
{
}
