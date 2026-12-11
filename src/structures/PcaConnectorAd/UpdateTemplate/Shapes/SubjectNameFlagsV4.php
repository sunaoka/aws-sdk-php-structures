<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $SanRequireDomainDns
 * @property bool|null $SanRequireSpn
 * @property bool|null $SanRequireDirectoryGuid
 * @property bool|null $SanRequireUpn
 * @property bool|null $SanRequireEmail
 * @property bool|null $SanRequireDns
 * @property bool|null $RequireDnsAsCn
 * @property bool|null $RequireEmail
 * @property bool|null $RequireCommonName
 * @property bool|null $RequireDirectoryPath
 */
class SubjectNameFlagsV4 extends Shape
{
    /**
     * @param array{
     *     SanRequireDomainDns?: bool|null,
     *     SanRequireSpn?: bool|null,
     *     SanRequireDirectoryGuid?: bool|null,
     *     SanRequireUpn?: bool|null,
     *     SanRequireEmail?: bool|null,
     *     SanRequireDns?: bool|null,
     *     RequireDnsAsCn?: bool|null,
     *     RequireEmail?: bool|null,
     *     RequireCommonName?: bool|null,
     *     RequireDirectoryPath?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
