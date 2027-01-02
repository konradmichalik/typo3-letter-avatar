<?php

declare(strict_types=1);

/*
 * This file is part of the "typo3_letter_avatar" TYPO3 CMS extension.
 *
 * (c) Konrad Michalik <hej@konradmichalik.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KonradMichalik\Typo3LetterAvatar\Tests\Unit\Utility;

use KonradMichalik\Ttt\Attribute\{WithEnvironment, WithTypo3ConfVars};
use KonradMichalik\Typo3LetterAvatar\Configuration;
use KonradMichalik\Typo3LetterAvatar\Utility\PathUtility;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Core\Environment;

use function define;
use function defined;

/**
 * PathUtilityTest.
 *
 * @author Konrad Michalik <hej@konradmichalik.dev>
 * @license GPL-2.0-or-later
 */
#[WithTypo3ConfVars([
    'SYS' => ['folderCreateMask' => '2775'],
    'EXTENSIONS' => [Configuration::EXT_KEY => []],
    'EXTCONF' => [Configuration::EXT_KEY => ['configuration' => ['imagePath' => self::IMAGE_PATH]]],
])]
#[WithEnvironment(composerMode: false)]
final class PathUtilityTest extends TestCase
{
    private const string IMAGE_PATH = '/.Build/var/tests/pathutil/';

    protected function setUp(): void
    {
        // Mock TYPO3 Environment (constants cannot be sandboxed via attributes)
        if (!defined('TYPO3_PATH_ROOT')) {
            define('TYPO3_PATH_ROOT', '/var/www/html');
        }
    }

    #[Test]
    public function getImageFolderReturnsPublicPathWithConfiguredImagePath(): void
    {
        $expected = Environment::getPublicPath().self::IMAGE_PATH;

        self::assertSame($expected, PathUtility::getImageFolder());
    }

    #[Test]
    public function getImageFolderCreatesTheDirectoryWhenMissing(): void
    {
        $folder = Environment::getPublicPath().self::IMAGE_PATH;
        self::assertDirectoryDoesNotExist($folder);

        PathUtility::getImageFolder();

        self::assertDirectoryExists($folder);
    }

    #[Test]
    #[WithTypo3ConfVars(['EXTCONF' => [Configuration::EXT_KEY => ['configuration' => ['imagePath' => '/.Build/var/tests/pathutil']]]])]
    public function getImageFolderAppendsTrailingSlashWhenMissing(): void
    {
        self::assertStringEndsWith('/', PathUtility::getImageFolder());
    }

    #[Test]
    public function getWebPathReturnsPathContainingImagePathAndFilename(): void
    {
        $webPath = PathUtility::getWebPath('avatar.png');

        self::assertStringContainsString('avatar.png', $webPath);
        self::assertStringNotContainsString('//avatar.png', $webPath);
    }

    #[Test]
    public function getWebPathStripsLeadingSlashFromFilename(): void
    {
        $withSlash = PathUtility::getWebPath('/avatar.png');
        $withoutSlash = PathUtility::getWebPath('avatar.png');

        self::assertSame($withoutSlash, $withSlash);
    }

    #[Test]
    #[WithTypo3ConfVars(['EXTCONF' => [Configuration::EXT_KEY => ['configuration' => ['imagePath' => '/.Build/var/tests/pathutil']]]])]
    public function getWebPathAppendsTrailingSlashToImagePathWhenMissing(): void
    {
        $webPath = PathUtility::getWebPath('avatar.png');

        self::assertStringEndsWith('/avatar.png', $webPath);
    }
}
