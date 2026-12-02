<?php

// SPDX-FileCopyrightText: 2026 Xquik contributors
//
// SPDX-License-Identifier: Apache-2.0

namespace Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use XTwitterScraper\Core\Conversion;
use XTwitterScraper\UserProfile;
use XTwitterScraper\UserWorkExperienceCompanyImage;
use XTwitterScraper\UserWorkExperienceCompanyUser;
use XTwitterScraper\UserWorkExperienceEntry;
use XTwitterScraper\X\Communities\CommunityGetInfoResponse\Community\Creator;
use XTwitterScraper\X\Communities\CommunityGetInfoResponse\Community\MembersFacepile;
use XTwitterScraper\X\Tweets\TweetAuthor;

/**
 * @internal
 */
final class WorkExperienceTest extends TestCase
{
    private const ENTRY = [
        'id' => '1501',
        'title' => 'Engineer',
        'companyName' => 'NASA',
        'employmentType' => 'FullTime',
        'location' => 'Remote',
        'description' => 'Builds the API.',
        'startMonth' => 3,
        'startYear' => 2024,
        'endMonth' => 11,
        'endYear' => 2026,
        'companyImage' => ['mediaId' => '9001', 'url' => 'https://pbs.twimg.com/media/logo.jpg'],
        'companyUser' => [
            'id' => '11348282',
            'username' => 'NASA',
            'name' => 'NASA',
            'profilePicture' => 'https://pbs.twimg.com/profile_images/1/a_normal.jpg',
            'profilePictureOriginal' => 'https://pbs.twimg.com/profile_images/1/a.jpg',
            'verifiedType' => 'Business',
        ],
    ];

    private const USER = ['id' => '1', 'name' => 'Ada', 'username' => 'ada', 'verified' => false];

    #[Test]
    public function testEachUserReadsItsWorkExperience(): void
    {
        $wire = self::USER + ['workExperience' => [self::ENTRY]];
        $profile = Conversion::coerce(UserProfile::class, value: $wire);
        $author = Conversion::coerce(TweetAuthor::class, value: $wire);
        $creator = Conversion::coerce(Creator::class, value: $wire);
        $member = Conversion::coerce(MembersFacepile::class, value: $wire);
        $this->assertInstanceOf(UserProfile::class, $profile);
        $this->assertInstanceOf(TweetAuthor::class, $author);
        $this->assertInstanceOf(Creator::class, $creator);
        $this->assertInstanceOf(MembersFacepile::class, $member);

        foreach ([$profile, $author, $creator, $member] as $user) {
            $entry = $user->workExperience[0] ?? null;
            $this->assertInstanceOf(UserWorkExperienceEntry::class, $entry);
            $this->assertSame('Engineer', $entry->title);
            $this->assertSame(2024, $entry->startYear);
            $this->assertSame('9001', $entry->companyImage?->mediaID);
            $this->assertSame('Business', $entry->companyUser?->verifiedType);
            $this->assertEquals(self::ENTRY, json_decode(json_encode($entry, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR));
            $this->assertNull($user->withWorkExperience(null)->workExperience);
            $this->assertSame([], $user->withWorkExperience([])->workExperience);
        }
    }

    #[Test]
    public function testAUserWithNoWorkHistoryReadsNull(): void
    {
        $this->assertNull(UserProfile::fromArray(self::USER)->workExperience);
        $this->assertNull(TweetAuthor::fromArray(self::USER)->workExperience);
        $this->assertNull(Creator::fromArray(self::USER)->workExperience);
        $this->assertNull(MembersFacepile::fromArray(self::USER)->workExperience);
    }

    #[Test]
    public function testEachUserBuildsWithItsWorkExperience(): void
    {
        $entry = UserWorkExperienceEntry::with(title: 'Engineer', startYear: 2024);
        $users = [
            UserProfile::with(id: '1', name: 'Ada', username: 'ada', workExperience: [$entry]),
            TweetAuthor::with(id: '1', name: 'Ada', username: 'ada', workExperience: [$entry]),
            Creator::with(id: '1', username: 'ada', verified: false, workExperience: [$entry]),
            MembersFacepile::with(id: '1', workExperience: [$entry]),
        ];

        foreach ($users as $user) {
            $this->assertSame('Engineer', $user->workExperience[0]->title ?? null);
            $this->assertSame('Lead', $user->withWorkExperience([['title' => 'Lead']])->workExperience[0]->title ?? null);
        }
    }

    #[Test]
    public function testAnEntryBuildsAndChangesEachField(): void
    {
        $image = UserWorkExperienceCompanyImage::with(mediaID: '9001', url: 'https://pbs.twimg.com/media/logo.jpg');
        $company = UserWorkExperienceCompanyUser::with(
            id: '11348282',
            username: 'NASA',
            name: 'NASA',
            profilePicture: 'https://pbs.twimg.com/profile_images/1/a_normal.jpg',
            profilePictureOriginal: 'https://pbs.twimg.com/profile_images/1/a.jpg',
            verifiedType: 'Business',
        );
        $entry = UserWorkExperienceEntry::with(
            id: '1501',
            title: 'Engineer',
            companyName: 'NASA',
            employmentType: 'FullTime',
            location: 'Remote',
            description: 'Builds the API.',
            startMonth: 3,
            startYear: 2024,
            endMonth: 11,
            endYear: 2026,
            companyImage: $image,
            companyUser: $company,
        );

        $this->assertEquals(self::ENTRY, json_decode(json_encode($entry, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR));

        $changed = $entry->withID('1502')->withTitle('Lead')->withCompanyName('X')->withEmploymentType('PartTime')
            ->withLocation('Berlin')->withDescription('Leads it.')->withStartMonth(1)->withStartYear(2025)
            ->withEndMonth(null)->withEndYear(null)
            ->withCompanyImage(UserWorkExperienceCompanyImage::with(mediaID: '9002'))
            ->withCompanyUser(UserWorkExperienceCompanyUser::with(username: 'x'))
        ;
        $this->assertSame(
            ['1502', 'Lead', 'X', 'PartTime', 'Berlin', 'Leads it.', 1, 2025, null, null, '9002', 'x'],
            [
                $changed->id, $changed->title, $changed->companyName, $changed->employmentType, $changed->location,
                $changed->description, $changed->startMonth, $changed->startYear, $changed->endMonth, $changed->endYear,
                $changed->companyImage?->mediaID, $changed->companyUser?->username,
            ],
        );

        $this->assertSame('9003', $image->withMediaID('9003')->mediaID);
        $this->assertSame('https://pbs.twimg.com/media/b.jpg', $image->withURL('https://pbs.twimg.com/media/b.jpg')->url);

        $renamed = $company->withID('2')->withUsername('xq')->withName('XQ')->withProfilePicture('p')
            ->withProfilePictureOriginal('o')->withVerifiedType('Government')
        ;
        $this->assertSame(
            ['2', 'xq', 'XQ', 'p', 'o', 'Government'],
            [$renamed->id, $renamed->username, $renamed->name, $renamed->profilePicture, $renamed->profilePictureOriginal, $renamed->verifiedType],
        );
    }
}
