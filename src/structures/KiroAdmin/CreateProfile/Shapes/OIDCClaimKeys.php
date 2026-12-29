<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateProfile\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $tokenIdClaimKey
 * @property string $userIdClaimKey
 * @property string $appClaimKey
 */
class OIDCClaimKeys extends Shape
{
    /**
     * @param array{
     *     tokenIdClaimKey: string,
     *     userIdClaimKey: string,
     *     appClaimKey: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
