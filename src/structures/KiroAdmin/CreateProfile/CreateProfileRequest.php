<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\IdentitySource $identitySource
 * @property string $profileName
 * @property string|null $description
 * @property Shapes\ReferenceTrackerConfiguration $referenceTrackerConfiguration
 * @property string|null $clientToken
 * @property string|null $kmsKeyArn
 * @property list<Shapes\Tag>|null $tags
 */
class CreateProfileRequest extends Request
{
    /**
     * @param array{
     *     identitySource: Shapes\IdentitySource,
     *     profileName: string,
     *     description?: string|null,
     *     referenceTrackerConfiguration: Shapes\ReferenceTrackerConfiguration,
     *     clientToken?: string|null,
     *     kmsKeyArn?: string|null,
     *     tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
