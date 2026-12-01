<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutPremiumRepositoryCatalogData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $description
 * @property list<string>|null $architectures
 * @property list<string>|null $operatingSystems
 * @property string|resource|\Psr\Http\Message\StreamInterface|null $logoImageBlob
 * @property string|null $aboutText
 * @property string|null $usageText
 * @property list<'BASE_IMAGES'|'APPLICATION_RUNTIMES'|'DATABASES'|'AI_ML'|'NETWORKING'|'SECURITY'|'MONITORING'|'CI_CD_TOOLS'|'KUBERNETES_EXTENSIONS'|'WEB_SERVERS'|'STREAMING'>|null $categories
 */
class RepositoryCatalogDataInput extends Shape
{
    /**
     * @param array{
     *     description?: string|null,
     *     architectures?: list<string>|null,
     *     operatingSystems?: list<string>|null,
     *     logoImageBlob?: string|resource|\Psr\Http\Message\StreamInterface|null,
     *     aboutText?: string|null,
     *     usageText?: string|null,
     *     categories?: list<'BASE_IMAGES'|'APPLICATION_RUNTIMES'|'DATABASES'|'AI_ML'|'NETWORKING'|'SECURITY'|'MONITORING'|'CI_CD_TOOLS'|'KUBERNETES_EXTENSIONS'|'WEB_SERVERS'|'STREAMING'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
