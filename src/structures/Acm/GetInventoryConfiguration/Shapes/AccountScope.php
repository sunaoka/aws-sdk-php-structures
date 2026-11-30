<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALL_ACCOUNTS'|'INCLUDE'|'EXCLUDE' $Mode
 * @property list<string>|null $OrganizationalUnitIds
 * @property list<string>|null $AccountIds
 */
class AccountScope extends Shape
{
    /**
     * @param array{
     *     Mode: 'ALL_ACCOUNTS'|'INCLUDE'|'EXCLUDE',
     *     OrganizationalUnitIds?: list<string>|null,
     *     AccountIds?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
