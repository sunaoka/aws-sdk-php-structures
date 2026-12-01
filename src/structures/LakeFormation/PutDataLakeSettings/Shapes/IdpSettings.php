<?php

namespace Sunaoka\Aws\Structures\LakeFormation\PutDataLakeSettings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<DataLakePrincipal>|null $Scope
 * @property bool|null $UseIAMRoleGrants
 */
class IdpSettings extends Shape
{
    /**
     * @param array{
     *     Scope?: list<DataLakePrincipal>|null,
     *     UseIAMRoleGrants?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
