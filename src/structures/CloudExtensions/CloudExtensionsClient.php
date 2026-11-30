<?php

namespace Sunaoka\Aws\Structures\CloudExtensions;

class CloudExtensionsClient extends \Aws\CloudExtensions\CloudExtensionsClient
{
    use CreateProfile\CreateProfileTrait;
    use CreateProfileEntry\CreateProfileEntryTrait;
    use DeleteProfile\DeleteProfileTrait;
    use DeleteProfileEntry\DeleteProfileEntryTrait;
    use GetExtension\GetExtensionTrait;
    use GetProfile\GetProfileTrait;
    use GetProfileEntry\GetProfileEntryTrait;
    use ListExtensionVersions\ListExtensionVersionsTrait;
    use ListExtensions\ListExtensionsTrait;
    use ListProfileEntries\ListProfileEntriesTrait;
    use ListProfiles\ListProfilesTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateProfile\UpdateProfileTrait;
    use UpdateProfileEntry\UpdateProfileEntryTrait;
}
