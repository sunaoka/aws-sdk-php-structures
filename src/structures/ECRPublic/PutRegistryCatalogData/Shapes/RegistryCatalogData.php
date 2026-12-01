<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutRegistryCatalogData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $displayName
 * @property string|null $description
 * @property string|null $logoUrl
 */
class RegistryCatalogData extends Shape
{
    /**
     * @param array{
     *     displayName?: string|null,
     *     description?: string|null,
     *     logoUrl?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
