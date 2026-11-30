<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Subject
 * @property list<string> $Identifiers
 * @property bool|null $HasAdditionalIdentifiers
 */
class InventoryCertificateIdentity extends Shape
{
    /**
     * @param array{
     *     Subject?: string|null,
     *     Identifiers: list<string>,
     *     HasAdditionalIdentifiers?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
