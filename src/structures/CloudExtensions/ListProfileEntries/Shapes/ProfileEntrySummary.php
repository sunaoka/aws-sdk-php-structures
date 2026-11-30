<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\ListProfileEntries\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $name
 * @property string $arn
 * @property string $profileId
 * @property string $profileName
 * @property string $extensionId
 * @property string $extensionDisplayName
 * @property VersionPolicy|null $versionPolicy
 * @property string|null $resolvedVersion
 * @property string|null $latestVersion
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class ProfileEntrySummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     name: string,
     *     arn: string,
     *     profileId: string,
     *     profileName: string,
     *     extensionId: string,
     *     extensionDisplayName: string,
     *     versionPolicy?: VersionPolicy|null,
     *     resolvedVersion?: string|null,
     *     latestVersion?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
