<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TemplateArn
 * @property Shapes\TemplateDefinition|null $Definition
 * @property bool|null $ReenrollAllCertificateHolders
 */
class UpdateTemplateRequest extends Request
{
    /**
     * @param array{
     *     TemplateArn: string,
     *     Definition?: Shapes\TemplateDefinition|null,
     *     ReenrollAllCertificateHolders?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
