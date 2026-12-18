<?php

namespace Sunaoka\Aws\Structures\ConnectCases\DeleteCase;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $caseId
 * @property 'ID'|'NAME'|null $identifierType
 */
class DeleteCaseRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     caseId: string,
     *     identifierType?: 'ID'|'NAME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
