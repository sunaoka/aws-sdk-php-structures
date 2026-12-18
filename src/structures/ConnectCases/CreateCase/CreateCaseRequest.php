<?php

namespace Sunaoka\Aws\Structures\ConnectCases\CreateCase;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string|null $templateId
 * @property list<Shapes\FieldValue>|null $fields
 * @property string|null $clientToken
 * @property Shapes\UserUnion|null $performedBy
 * @property array<string, string>|null $tags
 * @property string|null $customerId
 * @property string|null $title
 * @property string|null $status
 * @property string|null $templateName
 */
class CreateCaseRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     templateId?: string|null,
     *     fields?: list<Shapes\FieldValue>|null,
     *     clientToken?: string|null,
     *     performedBy?: Shapes\UserUnion|null,
     *     tags?: array<string, string>|null,
     *     customerId?: string|null,
     *     title?: string|null,
     *     status?: string|null,
     *     templateName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
