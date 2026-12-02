<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $organizationalUnitIds
 * @property bool|null $cleared
 */
class OrganizationalUnitIdsUpdate extends Shape
{
    /**
     * @param array{
     *     organizationalUnitIds?: list<string>|null,
     *     cleared?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
