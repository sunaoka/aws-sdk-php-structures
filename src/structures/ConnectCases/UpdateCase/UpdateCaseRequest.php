<?php

namespace Sunaoka\Aws\Structures\ConnectCases\UpdateCase;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $caseId
 * @property list<Shapes\FieldValue>|null $fields
 * @property Shapes\UserUnion|null $performedBy
 * @property string|null $customerId
 * @property string|null $title
 * @property string|null $status
 * @property 'ID'|'NAME'|null $identifierType
 */
class UpdateCaseRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     caseId: string,
     *     fields?: list<Shapes\FieldValue>|null,
     *     performedBy?: Shapes\UserUnion|null,
     *     customerId?: string|null,
     *     title?: string|null,
     *     status?: string|null,
     *     identifierType?: 'ID'|'NAME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
