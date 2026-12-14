# Usage

Show letter avatars for backend users, generate them in PHP and render them in Fluid templates.

## Give backend users an avatar

1. Install the extension and set it up:

    ```bash
    vendor/bin/typo3 extension:setup --extension=typo3_letter_avatar
    ```

1. Open a backend module that shows user avatars, such as the user list.

Every backend user without an uploaded image now shows a letter avatar, built by default from the real name or, if that is empty, the username. Each avatar is generated the first time it is shown and then reused. Colors and font come from the [configuration](configuration.md).

![User list with letter avatars](images/user-list.jpg)

## Generate an avatar in PHP

1. Create the avatar with `Avatar::create()` and save it:

    ```php
    use KonradMichalik\Typo3LetterAvatar\Enum\ColorMode;
    use KonradMichalik\Typo3LetterAvatar\Image\Avatar;

    $avatar = Avatar::create(
        name: 'Jane Doe',
        mode: ColorMode::RANDOM,
    );
    $avatar->save();

    $webPath = $avatar->getWebPath();
    ```

`$webPath` points to the generated image. `Avatar::create()` takes the parameters of the [`letter:avatar` ViewHelper](reference.md#letteravatar), with enums instead of strings for `mode`, `imageFormat`, `transform` and `shape`. It reads only `imagePath` and the color lists from the configuration; other unset parameters use the defaults of [`AbstractImageProvider`](../Classes/Image/AbstractImageProvider.php): `size` 100 and `mode` `CUSTOM`, so pass a `mode` other than `CUSTOM`, or both colors.

## Show an avatar in a Fluid template

1. Import the namespace and use the ViewHelper as the image source:

    ```html
    <html xmlns:letter="http://typo3.org/ns/KonradMichalik/Typo3LetterAvatar/ViewHelpers">

    <img src="{letter:avatar(name: 'Jane Doe')}" alt="Avatar of Jane Doe" />
    ```

The ViewHelper generates the image on first use and returns its web path, for example for frontend users. All arguments: [`letter:avatar`](reference.md#letteravatar).

## Remove generated avatars

1. Run [`avatar:clear`](reference.md#avatarclear):

    ```bash
    vendor/bin/typo3 avatar:clear
    ```

Avatars are generated again the next time they are shown.
