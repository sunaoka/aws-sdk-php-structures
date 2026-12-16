<?php

namespace Sunaoka\Aws\Structures\CODA\DeletePackage;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $PackageArn
 */
class DeletePackageRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     PackageArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
