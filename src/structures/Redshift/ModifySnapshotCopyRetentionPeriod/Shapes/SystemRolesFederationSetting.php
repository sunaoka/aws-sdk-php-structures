<?php

namespace Sunaoka\Aws\Structures\Redshift\ModifySnapshotCopyRetentionPeriod\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $Roles
 * @property bool|null $Inherited
 */
class SystemRolesFederationSetting extends Shape
{
    /**
     * @param array{
     *     Roles?: list<string>|null,
     *     Inherited?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
