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

use Composer\Autoload;
use ShipMonk\ComposerDependencyAnalyser;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;

$rootPath = dirname(__DIR__, 2);

/** @var Autoload\ClassLoader $loader */
$loader = require $rootPath.'/vendor/autoload.php';
$loader->register();

$configuration = new ComposerDependencyAnalyser\Config\Configuration();
$configuration
    ->addPathToScan($rootPath.'/Configuration', false)
    ->addPathsToExclude([
        $rootPath.'/Tests/CGL',
    ])
    // The image extensions are optional drivers (see "suggest"), so they cannot be required.
    // Which of them are loaded, and with that which classes are known, depends on the machine.
    ->ignoreErrorsOnExtensions(['ext-exif', 'ext-gd', 'ext-imagick'], [ErrorType::SHADOW_DEPENDENCY])
    ->ignoreUnknownClasses(['Gmagick', 'GmagickDraw', 'Imagick', 'ImagickDraw', 'ImagickPixel'])
    ->disableReportingUnmatchedIgnores()
;

return $configuration;
