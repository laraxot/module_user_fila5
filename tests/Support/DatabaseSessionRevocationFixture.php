<?php

declare(strict_types=1);

namespace Modules\User\Tests\Support;

use Closure;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\BaseUser;
use PHPUnit\Framework\Assert;

final class DatabaseSessionRevocationFixture
{
    private const string CONNECTION = 'session_revocation_test';

    private const string TABLE = 'qa_session_revocation_fixture';

    public const string CURRENT = 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';

    public const string PREVIOUS = 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';

    public const string OTHER = 'cccccccccccccccccccccccccccccccccccccccc';

    public const string ANONYMOUS = 'dddddddddddddddddddddddddddddddddddddddd';

    /**
     * @param  Closure(): void  $revoke
     * @param  list<string>  $expected
     */
    public static function assertRemainingAfter(BaseUser $user, BaseUser $other, Closure $revoke, array $expected): void
    {
        $defaultConnection = DB::connection();
        Assert::assertFalse($defaultConnection->getSchemaBuilder()->hasTable(self::TABLE));
        $connections = config('database.connections');
        Assert::assertIsArray($connections);
        Assert::assertArrayNotHasKey(self::CONNECTION, $connections);
        $session = session();
        $originalSessionId = $session->getId();
        $originalConfig = [
            'database.connections' => $connections,
            'session.driver' => config('session.driver'),
            'session.connection' => config('session.connection'),
            'session.table' => config('session.table'),
        ];

        config([
            'database.connections.'.self::CONNECTION => [
                'driver' => 'sqlite',
                'url' => null,
                'database' => ':memory:',
                'prefix' => '',
            ],
            'session.driver' => 'database',
            'session.connection' => self::CONNECTION,
            'session.table' => self::TABLE,
        ]);

        try {
            DB::purge(self::CONNECTION);
            $connection = DB::connection(self::CONNECTION);
            Assert::assertNotSame($defaultConnection, $connection);
            $connection->getSchemaBuilder()->create(self::TABLE, static function (Blueprint $table): void {
                $table->string('id', 40)->primary();
                $table->string('user_id')->nullable();
            });
            $connection->table(self::TABLE)->insert([
                ['id' => self::CURRENT, 'user_id' => $user->getKey()],
                ['id' => self::PREVIOUS, 'user_id' => $user->getKey()],
                ['id' => self::OTHER, 'user_id' => $other->getKey()],
                ['id' => self::ANONYMOUS, 'user_id' => null],
            ]);
            $session->setId(self::CURRENT);

            $revoke();

            Assert::assertSame($expected, $connection->table(self::TABLE)->orderBy('id')->pluck('id')->all());
        } finally {
            DB::purge(self::CONNECTION);
            config($originalConfig);
            $session->setId($originalSessionId);
        }
    }
}
