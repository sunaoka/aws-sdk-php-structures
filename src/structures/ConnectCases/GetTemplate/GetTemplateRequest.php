<?php

namespace Sunaoka\Aws\Structures\ConnectCases\GetTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $templateId
 * @property 'ID'|'NAME'|null $identifierType
 */
class GetTemplateRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     templateId: string,
     *     identifierType?: 'ID'|'NAME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
