<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreFromRecoveryPoint\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS'|null $mode
 * @property bool|null $inherited
 */
class IdentityFederationSetting extends Shape
{
    /**
     * @param array{
     *     mode?: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS'|null,
     *     inherited?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
