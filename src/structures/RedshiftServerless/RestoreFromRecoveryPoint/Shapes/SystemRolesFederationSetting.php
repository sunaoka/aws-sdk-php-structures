<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\RestoreFromRecoveryPoint\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $roles
 * @property bool|null $inherited
 */
class SystemRolesFederationSetting extends Shape
{
    /**
     * @param array{
     *     roles?: list<string>|null,
     *     inherited?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
