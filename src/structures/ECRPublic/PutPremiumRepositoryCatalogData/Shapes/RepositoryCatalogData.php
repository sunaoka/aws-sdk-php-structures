<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutPremiumRepositoryCatalogData\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $description
 * @property list<string>|null $architectures
 * @property list<string>|null $operatingSystems
 * @property string|null $logoUrl
 * @property string|null $aboutText
 * @property string|null $usageText
 * @property bool|null $marketplaceCertified
 * @property list<'BASE_IMAGES'|'APPLICATION_RUNTIMES'|'DATABASES'|'AI_ML'|'NETWORKING'|'SECURITY'|'MONITORING'|'CI_CD_TOOLS'|'KUBERNETES_EXTENSIONS'|'WEB_SERVERS'|'STREAMING'>|null $categories
 * @property list<'FIPS'|'STIG'|'SIGNED'|'SBOM'|'CIS'>|null $badges
 * @property list<'IMAGE'|'HELM'>|null $artifactTypes
 */
class RepositoryCatalogData extends Shape
{
    /**
     * @param array{
     *     description?: string|null,
     *     architectures?: list<string>|null,
     *     operatingSystems?: list<string>|null,
     *     logoUrl?: string|null,
     *     aboutText?: string|null,
     *     usageText?: string|null,
     *     marketplaceCertified?: bool|null,
     *     categories?: list<'BASE_IMAGES'|'APPLICATION_RUNTIMES'|'DATABASES'|'AI_ML'|'NETWORKING'|'SECURITY'|'MONITORING'|'CI_CD_TOOLS'|'KUBERNETES_EXTENSIONS'|'WEB_SERVERS'|'STREAMING'>|null,
     *     badges?: list<'FIPS'|'STIG'|'SIGNED'|'SBOM'|'CIS'>|null,
     *     artifactTypes?: list<'IMAGE'|'HELM'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
