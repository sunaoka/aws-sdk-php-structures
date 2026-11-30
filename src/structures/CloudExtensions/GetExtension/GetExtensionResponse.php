<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $displayName
 * @property string $arn
 * @property string $version
 * @property string|null $overview
 * @property string|null $documentationLink
 * @property string|null $releaseNotes
 * @property \Aws\Api\DateTimeResult $releasedAt
 * @property string|null $description
 * @property Shapes\ExtensionConfiguration|null $configuration
 */
class GetExtensionResponse extends Response
{
}
