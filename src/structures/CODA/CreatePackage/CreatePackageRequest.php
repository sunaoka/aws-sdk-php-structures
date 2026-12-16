<?php

namespace Sunaoka\Aws\Structures\CODA\CreatePackage;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $Name
 * @property list<string> $CapabilityArns
 * @property string|null $Description
 * @property array<string, string>|null $Tags
 */
class CreatePackageRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     Name: string,
     *     CapabilityArns: list<string>,
     *     Description?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
