<?php
use Cylancer\CyNewsletter\Controller\UserSettingsController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || die('Access denied.');

/**
 *
 * This file is part of the "cy_newsletter" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */


ExtensionUtility::configurePlugin(
    'CyNewsletter',
    'UserSettings',
    [
        UserSettingsController::class => 'show, save'
    ],
    // non-cacheable actions
    [
        UserSettingsController::class => 'show,save'
    ]
);

// E-Mail Templates
// Numeric keys: the TemplatedEmailFactory fails with string keys if a site sets own e-mail paths
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['templateRootPaths'][1796327321] = 'EXT:cy_newsletter/Resources/Private/Templates/NewsRememberEmail/';
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['layoutRootPaths'][1796327321] = 'EXT:cy_newsletter/Resources/Private/Layouts/NewsRememberEmail/';
