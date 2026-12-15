<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListTestTemplateVersions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $testTemplateArn
 * @property string $name
 * @property string|null $description
 * @property string|null $versionDescription
 * @property \Aws\Api\DateTimeResult|null $versionCreatedAt
 * @property string|null $version
 */
class TestTemplateVersionSummary extends Shape
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     name: string,
     *     description?: string|null,
     *     versionDescription?: string|null,
     *     versionCreatedAt?: \Aws\Api\DateTimeResult|null,
     *     version?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
