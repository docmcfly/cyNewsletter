<?php

declare(strict_types=1);

namespace Cylancer\CyNewsletter\Task;

use Cylancer\CyNewsletter\Domain\Model\NewsletterLog;
use Cylancer\CyNewsletter\Domain\Model\UserNewsletterOptions;
use Cylancer\CyNewsletter\Domain\Repository\FrontendUserRepository;
use Cylancer\CyNewsletter\Domain\Repository\NewsletterLogRepository;
use GeorgRinger\News\Domain\Repository\NewsRepository;
use Psr\Http\Message\ServerRequestFactoryInterface;
use Symfony\Component\Mime\Address;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Mail\FluidEmail;
use TYPO3\CMS\Core\Mail\MailerInterface;
use TYPO3\CMS\Core\Mail\TemplatedEmailFactory;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\MailUtility;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;
use TYPO3\CMS\Scheduler\Task\AbstractTask;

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
class SendNewsletterTask extends AbstractTask
{
    public const NEWS_PUBLIC_OFFSET = 3600;

    // The names of the properties must not change: tasks of older versions are migrated by the core with them.
    // The types allow strings, because older tasks stored them in this way.
    public int|string $newsStoragePageId = 0;

    public int|string $feUserPageId = 0;

    public int|string $logStoragePageId = 0;

    public int|string $maxCharacters = 300;

    public int|string $newsDisplayPageUid = 0;

    public string $subjectPrefix = '';

    public string $readMore = 'Weiterlesen...';

    public string $senderName = '';

    public string $siteIdentifier = '';

    public function __construct(
        private readonly FrontendUserRepository $frontendUserRepository,
        private readonly NewsRepository $newsRepository,
        private readonly NewsletterLogRepository $newsletterLogRepository,
        private readonly PersistenceManagerInterface $persistenceManager,
        private readonly TemplatedEmailFactory $templatedEmailFactory,
        private readonly MailerInterface $mailer,
        private readonly SiteFinder $siteFinder,
        private readonly ServerRequestFactoryInterface $serverRequestFactory,
        private readonly ConnectionPool $connectionPool
    ) {
        parent::__construct();
    }

    private function init(): void
    {
        $querySettings = $this->frontendUserRepository->createQuery()->getQuerySettings();
        $querySettings->setStoragePageIds([(int) $this->feUserPageId]);
        $this->frontendUserRepository->setDefaultQuerySettings($querySettings);

        $querySettings = $this->newsRepository->createQuery()->getQuerySettings();
        $querySettings->setStoragePageIds([(int) $this->newsStoragePageId]);
        $this->newsRepository->setDefaultQuerySettings($querySettings);

        $querySettings = $this->newsletterLogRepository->createQuery()->getQuerySettings();
        $querySettings->setStoragePageIds([(int) $this->logStoragePageId]);
        $this->newsletterLogRepository->setDefaultQuerySettings($querySettings);
    }

    public function execute(): bool
    {
        $this->init();
        $logStoragePageId = (int) $this->logStoragePageId;
        $newsStoragePageId = (int) $this->newsStoragePageId;

        if ($this->newsletterLogRepository->countAll() == 0) {
            foreach ($this->newsRepository->findAll() as $news) {
                $newletterLog = GeneralUtility::makeInstance(NewsletterLog::class);
                $newletterLog->setPid($logStoragePageId);
                $newletterLog->setNews($news);
                $this->newsletterLogRepository->add($newletterLog);
            }
            $this->persistenceManager->persistAll();
            return true;
        }

        $nlqb = $this->connectionPool->getQueryBuilderForTable('tx_cynewsletter_domain_model_newsletterlog');
        $nlqb->select('news')
            ->from('tx_cynewsletter_domain_model_newsletterlog')
            ->where($nlqb->expr()->eq('pid', $logStoragePageId));

        $nqb = $this->connectionPool->getQueryBuilderForTable('tx_news_domain_model_news');
        $nqb->select('*')
            ->from('tx_news_domain_model_news')
            ->where($nqb->expr()->eq('pid', $newsStoragePageId));
        $sql = $nqb->getSQL() . ' AND `uid` NOT IN ( ' . $nlqb->getSQL() . ' ) ';

        $request = $this->createRequest($this->siteIdentifier);
        foreach ($this->newsRepository->createQuery()->statement($sql)->execute() as $n) {
            $t = time();
            $plusOneHour = $t - SendNewsletterTask::NEWS_PUBLIC_OFFSET;

            if ($n->getDatetime()->getTimestamp() < $plusOneHour && ($n->getArchive() == null || $n->getArchive()->getTimestamp() > $t)) {
                $newsletterOptions = $n->getIstopnews() ? [
                    UserNewsletterOptions::ALL_NEWS,
                    UserNewsletterOptions::ONLY_IMPORTANT_NEWS
                ] : [
                    UserNewsletterOptions::ALL_NEWS
                ];

                $subject = $this->subjectPrefix . $n->getTitle();
                $uq = $this->frontendUserRepository->createQuery();
                foreach ($uq->matching($uq->logicalAnd($uq->in('newsletterSetting', $newsletterOptions), $uq->equals('disable', '0'), $uq->logicalNot($uq->equals('email', ''))))->execute() as $u) {
                    $fluidEmail = $this->templatedEmailFactory->createFromRequest($request);
                    $fluidEmail
                        ->to(new Address($u->getEmail(), $u->getName()))
                        ->from(new Address(MailUtility::getSystemFromAddress(), $this->senderName))
                        ->subject($subject)
                        ->format(FluidEmail::FORMAT_BOTH) // send HTML and plaintext mail
                        ->setTemplate('NewsRememberEmail')
                        ->assign('user', $u)
                        ->assign('news', $n)
                        ->assign('pageUid', (int) $this->newsDisplayPageUid)
                        ->assign('maxCharacters', (int) $this->maxCharacters)
                        ->assign('readMore', $this->readMore);
                    $this->mailer->send($fluidEmail);
                }

                $newletterLog = GeneralUtility::makeInstance(NewsletterLog::class);
                $newletterLog->setPid($logStoragePageId);
                $newletterLog->setNews($n);
                $this->newsletterLogRepository->add($newletterLog);
            }
        }
        $this->persistenceManager->persistAll();
        return true;
    }

    private function createRequest(string $siteIdentifier): ServerRequestInterface
    {
        $site = $this->siteFinder->getSiteByIdentifier($siteIdentifier);
        return $this->serverRequestFactory->createServerRequest('GET', $site->getBase())
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE)
            ->withAttribute('site', $site)
            ->withAttribute('extbase', GeneralUtility::makeInstance(ExtbaseRequestParameters::class));
    }

    public function getAdditionalInformation(): string
    {
        return 'News page id :' . $this->newsStoragePageId .
            ' / feUserPageId: ' . $this->feUserPageId .
            ' / logStoragePageId: ' . $this->logStoragePageId .
            ' / newsDisplayPageUid: ' . $this->newsDisplayPageUid .
            ' / maxCharacters: ' . $this->maxCharacters .
            ' / subjectPrefix: ' . $this->subjectPrefix .
            ' / senderName: ' . $this->senderName .
            ' / siteIdentifier: ' . $this->siteIdentifier;
    }

    /**
     * The keys are the columns of the table tx_scheduler_task (see the TCA override of this extension).
     */
    public function getTaskParameters(): array
    {
        return [
            'tx_cynewsletter_news_storage_page_id' => (int) $this->newsStoragePageId,
            'tx_cynewsletter_fe_user_page_id' => (int) $this->feUserPageId,
            'tx_cynewsletter_log_storage_page_id' => (int) $this->logStoragePageId,
            'tx_cynewsletter_news_display_page_uid' => (int) $this->newsDisplayPageUid,
            'tx_cynewsletter_max_characters' => (int) $this->maxCharacters,
            'tx_cynewsletter_subject_prefix' => $this->subjectPrefix,
            'tx_cynewsletter_sender_name' => $this->senderName,
            'tx_cynewsletter_site_identifier' => $this->siteIdentifier,
            'tx_cynewsletter_read_more' => $this->readMore,
        ];
    }

    /**
     * The old names (the properties of the former serialized tasks) are read, too: the core migrates the tasks with them.
     */
    public function setTaskParameters(array $parameters): void
    {
        $value = static fn (string $old, string $field, mixed $default): mixed
            => $parameters[$old] ?? $parameters[$field] ?? $default;
        // The page selector of the form submits "pages_<uid>", the database holds the uid only.
        $pageUid = static fn (mixed $page): int => (int) str_replace('pages_', '', (string) $page);

        $this->newsStoragePageId = $pageUid($value('newsStoragePageId', 'tx_cynewsletter_news_storage_page_id', 0));
        $this->feUserPageId = $pageUid($value('feUserPageId', 'tx_cynewsletter_fe_user_page_id', 0));
        $this->logStoragePageId = $pageUid($value('logStoragePageId', 'tx_cynewsletter_log_storage_page_id', 0));
        $this->newsDisplayPageUid = $pageUid($value('newsDisplayPageUid', 'tx_cynewsletter_news_display_page_uid', 0));
        $this->maxCharacters = (int) $value('maxCharacters', 'tx_cynewsletter_max_characters', 300);
        $this->subjectPrefix = (string) $value('subjectPrefix', 'tx_cynewsletter_subject_prefix', '');
        $this->senderName = (string) $value('senderName', 'tx_cynewsletter_sender_name', '');
        $this->siteIdentifier = (string) $value('siteIdentifier', 'tx_cynewsletter_site_identifier', '');
        $this->readMore = (string) $value('readMore', 'tx_cynewsletter_read_more', 'Weiterlesen...');
    }

    /**
     * Items of the site selection in the task form (itemsProcFunc).
     */
    public function populateSites(array &$params): void
    {
        foreach (GeneralUtility::makeInstance(SiteFinder::class)->getAllSites() as $site) {
            $params['items'][] = ['label' => $site->getIdentifier(), 'value' => $site->getIdentifier()];
        }
    }
}
