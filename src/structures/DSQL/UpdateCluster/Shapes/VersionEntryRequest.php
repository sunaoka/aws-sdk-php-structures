<?php

namespace Sunaoka\Aws\Structures\DSQL\UpdateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $version
 * @property 'DEFAULT'|'ALLOW'|'DRAIN'|'CANCEL'|'DECOMMISSION' $action
 */
class VersionEntryRequest extends Shape
{
    /**
     * @param array{
     *     version: string,
     *     action: 'DEFAULT'|'ALLOW'|'DRAIN'|'CANCEL'|'DECOMMISSION'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
