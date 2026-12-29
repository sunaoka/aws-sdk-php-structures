<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\UpdateProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileArn
 * @property string|null $profileName
 * @property string|null $description
 * @property Shapes\ReferenceTrackerConfiguration|null $referenceTrackerConfiguration
 * @property string|null $kmsKeyArn
 */
class UpdateProfileRequest extends Request
{
    /**
     * @param array{
     *     profileArn: string,
     *     profileName?: string|null,
     *     description?: string|null,
     *     referenceTrackerConfiguration?: Shapes\ReferenceTrackerConfiguration|null,
     *     kmsKeyArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
