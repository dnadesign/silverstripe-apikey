<?php

namespace Sminnee\ApiKey;

use InvalidArgumentException;
use LogicException;
use SilverStripe\Core\Config\Config;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBDatetime;
use SilverStripe\Security\Member;

/**
 * Represents an API key associated with a Member.
 * Keys are unique, randomly generated strings used for authenticating
 * headless API requests.
 */
class MemberApiKey extends DataObject
{
    private static string $table_name = 'MemberApiKey';

    private static array $db = [
        'ApiKey' => 'Varchar(48)',
        'LastUsed' => 'DBDatetime',
        'TimesUsed' => 'Int',
    ];

    private static array $indexes = [
        'ApiKeyIdx' => ['type' => 'unique', 'columns' => ['ApiKey']],
    ];

    private static array $has_one = [
        'Member' => Member::class,
    ];

    private static array $summary_fields = [
        'ApiKey',
        'LastUsed',
        'TimesUsed',
    ];

    /**
     * Defines the length of randomly-generated keys
     */
    private static int $key_length = 48;

    /**
     * MemberApiKey factory. Writes to the database.
     *
     * @param int $memberID The member to create a key for
     */
    public static function createKey(int $memberID): MemberApiKey
    {
        if (!$memberID) {
            throw new InvalidArgumentException('Please pass a numeric $memberID');
        }

        // Find a unique key
        $key = self::randKey();
        while (MemberApiKey::get()->filter(['ApiKey' => $key])->count() > 0) {
            $key = self::randKey();
        }

        // Construct record
        $obj = new MemberApiKey();
        $obj->MemberID = $memberID;
        $obj->ApiKey = $key;
        $obj->write();

        return $obj;
    }

    /**
     * Find the relevant MemberApiKey object for the given key.
     *
     * @throws LogicException If multiple records found (database corruption)
     */
    public static function findByKey(string $key): ?MemberApiKey
    {
        $matches = MemberApiKey::get()->filter(['ApiKey' => $key]);
        return match ($matches->count()) {
            1 => $matches->first(),
            0 => null,
            default => throw new LogicException("Multiple MemberApiKey records for '$key' - database corrupt!"),
        };
    }

    /**
     * Mark the given key as used.
     * Keeps usage stats up-to-date.
     */
    public function markUsed(): void
    {
        $this->LastUsed = DBDatetime::now()->Rfc2822();
        $this->TimesUsed++;
        $this->write();
    }

    /**
     * Helper function to generate a random key.
     */
    protected static function randKey(): string
    {
        $key = '';
        $src = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $keyLength = Config::inst()->get(self::class, 'key_length');

        for ($i = 0; $i < $keyLength; $i++) {
            $key .= $src[random_int(0, strlen($src) - 1)];
        }

        return $key;
    }
}
