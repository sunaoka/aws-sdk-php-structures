<?php

namespace Sunaoka\Aws\Structures\Glue\CreateCatalog\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Identifier
 * @property string|null $ConnectionName
 * @property string|null $ConnectionType
 * @property SyncConfiguration|null $SyncConfiguration
 */
class FederatedCatalog extends Shape
{
    /**
     * @param array{
     *     Identifier?: string|null,
     *     ConnectionName?: string|null,
     *     ConnectionType?: string|null,
     *     SyncConfiguration?: SyncConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
