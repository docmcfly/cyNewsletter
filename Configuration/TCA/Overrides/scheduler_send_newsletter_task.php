<?php

declare(strict_types=1);

use Cylancer\CyNewsletter\Task\SendNewsletterTask;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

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

if (isset($GLOBALS['TCA']['tx_scheduler_task'])) {
    $translationPath = 'LLL:EXT:cy_newsletter/Resources/Private/Language/locallang_task_sendNewsLetter.xlf:task.sendNewsletter.';

    // Page selector (page tree): the form submits "pages_<uid>", the database holds the uid only.
    $page = static fn (string $label): array => [
        'label' => $label,
        'config' => [
            'type' => 'group',
            'allowed' => 'pages',
            'size' => 1,
            'maxitems' => 1,
            'minitems' => 1,
        ],
    ];

    // The columns are created in the database automatically from this TCA.
    ExtensionManagementUtility::addTCAcolumns('tx_scheduler_task', [
        'tx_cynewsletter_news_storage_page_id' => $page($translationPath . 'newsStoragePageId'),
        'tx_cynewsletter_fe_user_page_id' => $page($translationPath . 'feUserPageId'),
        'tx_cynewsletter_log_storage_page_id' => $page($translationPath . 'logStoragePageId'),
        'tx_cynewsletter_news_display_page_uid' => $page($translationPath . 'newsDisplayPageUid'),
        'tx_cynewsletter_max_characters' => [
            'label' => $translationPath . 'maxCharacters',
            'config' => [
                'type' => 'number',
                'range' => ['lower' => 0, 'upper' => 99999],
                'default' => 300,
            ],
        ],
        'tx_cynewsletter_subject_prefix' => [
            'label' => $translationPath . 'subjectPrefix',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'tx_cynewsletter_sender_name' => [
            'label' => $translationPath . 'senderName',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'tx_cynewsletter_site_identifier' => [
            'label' => $translationPath . 'siteIdentifier',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [],
                'itemsProcFunc' => SendNewsletterTask::class . '->populateSites',
                'dbFieldLength' => 255,
                'required' => true,
            ],
        ],
        'tx_cynewsletter_read_more' => [
            'label' => $translationPath . 'readMore',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
                'required' => true,
                'default' => 'Weiterlesen...',
            ],
        ],
    ]);

    // Label of the group of the task type in the list of task types
    $GLOBALS['TCA']['tx_scheduler_task']['columns']['tasktype']['config']['itemGroups']['cy_newsletter']
        = 'LLL:EXT:cy_newsletter/Resources/Private/Language/locallang_be.xlf:plugins.group.cyNewsletter.name';

    ExtensionManagementUtility::addRecordType(
        [
            'label' => $translationPath . 'title',
            'description' => $translationPath . 'description',
            'value' => SendNewsletterTask::class,
            'icon' => 'mimetypes-x-tx_scheduler_task_group',
            'group' => 'cy_newsletter',
        ],
        '
            --div--;core.form.tabs:general,
                tasktype,
                task_group,
                description,
            --div--;' . $translationPath . 'tab.newsletter,
                tx_cynewsletter_news_storage_page_id,
                tx_cynewsletter_fe_user_page_id,
                tx_cynewsletter_log_storage_page_id,
                tx_cynewsletter_news_display_page_uid,
                tx_cynewsletter_max_characters,
                tx_cynewsletter_subject_prefix,
                tx_cynewsletter_sender_name,
                tx_cynewsletter_site_identifier,
                tx_cynewsletter_read_more,
            --div--;core.form.tabs:timing,
                --palette--;;execution,
            --div--;core.form.tabs:access,
                disable,
            --div--;core.form.tabs:extended,
        ',
        [],
        '',
        'tx_scheduler_task'
    );
}
