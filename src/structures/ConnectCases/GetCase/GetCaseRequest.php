<?php

namespace Sunaoka\Aws\Structures\ConnectCases\GetCase;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $caseId
 * @property string $domainId
 * @property list<Shapes\FieldIdentifier>|null $fields
 * @property string|null $nextToken
 * @property 'ID'|'NAME'|null $identifierType
 */
class GetCaseRequest extends Request
{
    /**
     * @param array{
     *     caseId: string,
     *     domainId: string,
     *     fields?: list<Shapes\FieldIdentifier>|null,
     *     nextToken?: string|null,
     *     identifierType?: 'ID'|'NAME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
