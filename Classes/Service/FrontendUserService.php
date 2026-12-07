<?php
namespace Cylancer\CyNewsletter\Service;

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

use TYPO3\CMS\Core\SingletonInterface;
use Cylancer\CyNewsletter\Domain\Repository\FrontendUserRepository;
use TYPO3\CMS\Core\Context\Context;
use Cylancer\CyNewsletter\Domain\Model\FrontendUser;

class FrontendUserService implements SingletonInterface
{

    public function __construct(
        private readonly FrontendUserRepository $frontendUserRepository,
        private readonly Context $context
    ) {
    }

    public function getCurrentUser(): ?FrontendUser
    {
        if (!$this->isLogged()) {
            return null;
        }
        return $this->frontendUserRepository->findByUid($this->getCurrentUserUid());
    }

    public function getCurrentUserUid(): ?int
    {
        if (!$this->isLogged()) {
            return null;
        }
        return (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
    }

    public function isLogged(): bool
    {
        return (bool) $this->context->getPropertyFromAspect('frontend.user', 'isLoggedIn');
    }

}
