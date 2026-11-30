<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\ListExtensionVersions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $displayName
 * @property string $arn
 * @property string $version
 * @property string|null $overview
 * @property string|null $documentationLink
 * @property string|null $releaseNotes
 * @property \Aws\Api\DateTimeResult $releasedAt
 */
class ExtensionSummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     displayName: string,
     *     arn: string,
     *     version: string,
     *     overview?: string|null,
     *     documentationLink?: string|null,
     *     releaseNotes?: string|null,
     *     releasedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
