<?php

namespace Sunaoka\Aws\Structures\CODA\CreatePackage\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $PackageArn
 * @property 'SERVICE_PROVIDER'|'AWS_MANAGED' $OwnerType
 * @property string $Name
 * @property string|null $Description
 * @property list<string> $CapabilityArns
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property array<string, string>|null $Tags
 */
class PackageDetail extends Shape
{
    /**
     * @param array{
     *     PackageArn: string,
     *     OwnerType: 'SERVICE_PROVIDER'|'AWS_MANAGED',
     *     Name: string,
     *     Description?: string|null,
     *     CapabilityArns: list<string>,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
