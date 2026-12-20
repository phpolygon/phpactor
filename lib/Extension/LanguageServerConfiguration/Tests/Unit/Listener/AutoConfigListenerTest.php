<?php

namespace Phpactor\Extension\LanguageServerConfiguration\Tests\Unit\Listener;

use PHPUnit\Framework\Attributes\DataProvider;
use Generator;
use PHPUnit\Framework\TestCase;
use Phpactor\Configurator\Adapter\Test\TestChangeSuggestor;
use Phpactor\Configurator\Configurator;
use Phpactor\Configurator\Model\Change;
use Phpactor\Configurator\Model\ChangeApplicator;
use Phpactor\Configurator\Model\Changes;
use Phpactor\Extension\LanguageServerConfiguration\Listener\AutoConfigListener;
use Phpactor\LanguageServer\Core\Server\ClientApi;
use Phpactor\LanguageServer\Core\Server\RpcClient\TestRpcClient;
use Phpactor\LanguageServer\Event\Initialized;
use function Amp\Promise\wait;
use function Amp\delay;

class AutoConfigListenerTest extends TestCase
{
    /**
     * @param array{title:string}|null $answer
     * @param list<bool> $expected
     */
    #[DataProvider('provideAnswers')]
    public function testAppliesTheAnswerOfTheClient(?array $answer, array $expected): void
    {
        $change = new class() implements Change {
            public function prompt(): string
            {
                return 'Enable something?';
            }
        };
        $applicator = new class() implements ChangeApplicator {
            /** @var list<bool> */
            public array $applied = [];

            public function apply(Change $change, bool $enable): bool
            {
                $this->applied[] = $enable;

                return true;
            }
        };
        $client = TestRpcClient::create();
        $listener = new AutoConfigListener(
            new Configurator(
                [new TestChangeSuggestor(fn () => Changes::from([$change]))],
                [$applicator]
            ),
            new ClientApi($client),
            true
        );

        foreach ($listener->getListenersForEvent(new Initialized()) as $callable) {
            $callable(new Initialized());
        }
        $client->responseWatcher()->resolveLastResponse($answer);
        wait(delay(200));

        self::assertSame($expected, $applicator->applied);
        self::assertCount(count($expected), $client->transmitter()->filterByMethod('window/showMessage'));
    }

    /**
     * @return Generator<string,array{array{title:string}|null,list<bool>}>
     */
    public static function provideAnswers(): Generator
    {
        yield 'yes' => [['title' => AutoConfigListener::YES], [true]];
        yield 'no' => [['title' => AutoConfigListener::NO], [false]];
        yield 'dismissed' => [null, []];
    }
}
