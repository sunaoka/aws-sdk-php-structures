<?php

namespace Sunaoka\Aws\Structures\SesV2\UpdateContactList;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ContactListName
 * @property list<Shapes\Topic>|null $Topics
 * @property string|null $Description
 * @property array<string, 'STRING'|'NUMBER'|'BOOLEAN'|'DATE'>|null $AttributesSchema
 */
class UpdateContactListRequest extends Request
{
    /**
     * @param array{
     *     ContactListName: string,
     *     Topics?: list<Shapes\Topic>|null,
     *     Description?: string|null,
     *     AttributesSchema?: array<string, 'STRING'|'NUMBER'|'BOOLEAN'|'DATE'>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
