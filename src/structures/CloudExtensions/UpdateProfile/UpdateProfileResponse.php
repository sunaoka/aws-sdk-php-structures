<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfile;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $name
 * @property string $arn
 * @property int $entryCount
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $description
 * @property Shapes\ExtensionDefaults|null $extensionDefaults
 */
class UpdateProfileResponse extends Response
{
}
