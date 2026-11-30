<?php

namespace Sunaoka\Aws\Structures\Redshift\ModifySnapshotCopyRetentionPeriod\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS'|null $Mode
 * @property bool|null $Inherited
 */
class IdentityFederationSetting extends Shape
{
    /**
     * @param array{
     *     Mode?: 'DEFAULT'|'FEDERATED'|'FEDERATED_WITH_GROUPS'|null,
     *     Inherited?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
