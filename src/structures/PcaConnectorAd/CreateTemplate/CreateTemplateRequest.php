<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ConnectorArn
 * @property string $Name
 * @property Shapes\TemplateDefinition $Definition
 * @property string|null $ClientToken
 * @property array<string, string>|null $Tags
 */
class CreateTemplateRequest extends Request
{
    /**
     * @param array{
     *     ConnectorArn: string,
     *     Name: string,
     *     Definition: Shapes\TemplateDefinition,
     *     ClientToken?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
