<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $IncludeSymmetricAlgorithms
 * @property bool|null $UserInteractionRequired
 * @property bool|null $RemoveInvalidCertificateFromPersonalStore
 * @property bool|null $NoSecurityExtension
 * @property bool|null $EnableKeyReuseOnNtTokenKeysetStorageFull
 */
class EnrollmentFlagsV4 extends Shape
{
    /**
     * @param array{
     *     IncludeSymmetricAlgorithms?: bool|null,
     *     UserInteractionRequired?: bool|null,
     *     RemoveInvalidCertificateFromPersonalStore?: bool|null,
     *     NoSecurityExtension?: bool|null,
     *     EnableKeyReuseOnNtTokenKeysetStorageFull?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
