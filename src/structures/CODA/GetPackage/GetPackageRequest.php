<?php

namespace Sunaoka\Aws\Structures\CODA\GetPackage;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $PackageArn
 */
class GetPackageRequest extends Request
{
    /**
     * @param array{PackageArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
