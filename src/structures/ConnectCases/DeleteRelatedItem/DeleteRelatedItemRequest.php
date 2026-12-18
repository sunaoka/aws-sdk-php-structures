<?php

namespace Sunaoka\Aws\Structures\ConnectCases\DeleteRelatedItem;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $caseId
 * @property string $relatedItemId
 * @property 'ID'|'NAME'|null $identifierType
 */
class DeleteRelatedItemRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     caseId: string,
     *     relatedItemId: string,
     *     identifierType?: 'ID'|'NAME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
