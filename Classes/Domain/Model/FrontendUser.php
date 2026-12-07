<?php
namespace Cylancer\CyNewsletter\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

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

class FrontendUser extends AbstractEntity
{

    protected int $newsletterSetting = 0;

    protected ?string $username = '';

    protected ?string $name = '';

    protected ?string $firstName = '';

    protected ?string $lastName = '';

    protected ?string $email = '';

    public function __construct()
    {
    }


    public function getNewsletterSetting(): int
    {
        return $this->newsletterSetting;
    }

    public function setNewsletterSetting(int $newsletterSetting): void
    {
        $this->newsletterSetting = $newsletterSetting;
    }

    public function setUsername(?string $username): void
    {
        $this->username = $username;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
}
