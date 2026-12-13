# Extending

Change the avatar configuration per backend user through a PSR-14 event.

## `BackendUserAvatarConfigurationEvent`

`KonradMichalik\Typo3LetterAvatar\Event\BackendUserAvatarConfigurationEvent` is dispatched before the avatar of a backend user is generated.

| Method | Returns or does |
| --- | --- |
| `getBackendUser()` | The `be_users` record as an array |
| `getConfiguration()` | The configuration the avatar is built with: `name`, `mode`, `theme`, `size`, `fontSize`, `fontPath`, `imageFormat`, `transform`, `shape` |
| `setConfiguration(array $configuration)` | Replaces that configuration. It accepts every parameter of [`letter:avatar`](reference.md#letteravatar), with enums instead of strings |

A listener that gives admins black-on-white avatars:

```php
<?php

declare(strict_types=1);

namespace Vendor\Package\EventListener;

use KonradMichalik\Typo3LetterAvatar\Enum\ColorMode;
use KonradMichalik\Typo3LetterAvatar\Event\BackendUserAvatarConfigurationEvent;

class ModifyLetterAvatarEventListener
{
    public function __invoke(BackendUserAvatarConfigurationEvent $event): void
    {
        $backendUser = $event->getBackendUser();
        
        // Example: Custom colors for admin users
        if ($backendUser['admin'] === 1) {
            $configuration = $event->getConfiguration();
            $configuration['mode'] = ColorMode::CUSTOM;
            $configuration['foregroundColor'] = '#000000';
            $configuration['backgroundColor'] = '#FFFFFF';
            
            $event->setConfiguration($configuration);
        }
    }
}
```

> [!NOTE]
> Remember to [register the event listener](https://docs.typo3.org/m/typo3/reference-coreapi/main/en-us/ApiOverview/Events/EventDispatcher/Index.html#registering-the-event-listener-via-file-services-yaml).
