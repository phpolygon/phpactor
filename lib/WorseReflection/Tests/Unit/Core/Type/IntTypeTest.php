<?php

namespace Phpactor\WorseReflection\Tests\Unit\Core\Type;

use Closure;
use ErrorException;
use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Phpactor\WorseReflection\Core\Type;
use Phpactor\WorseReflection\Core\Type\HexLiteralType;
use Phpactor\WorseReflection\Core\Type\IntLiteralType;

class IntTypeTest extends TestCase
{
    /**
     * @param Closure(): Type $operation
     */
    #[DataProvider('provideOperationsWithoutIntResult')]
    public function testDoesNotEvaluateOperationsWhichPhpCannotRepresent(Closure $operation): void
    {
        set_error_handler(function (int $severity, string $message): never {
            throw new ErrorException($message, 0, $severity);
        });

        try {
            $type = $operation();
        } finally {
            restore_error_handler();
        }

        self::assertSame('int', (string) $type);
    }

    /**
     * @return Generator<string,array{Closure(): Type}>
     */
    public static function provideOperationsWithoutIntResult(): Generator
    {
        // hexdec() returns a float for this literal
        $huge = new HexLiteralType('0xFFFFFFFFFFFFFFFF');
        $one = new IntLiteralType(1);

        yield 'not' => [fn () => $huge->bitwiseNot()];
        yield 'and' => [fn () => $huge->bitwiseAnd($one)];
        yield 'or with huge right operand' => [fn () => $one->bitwiseOr($huge)];
        yield 'xor' => [fn () => $huge->bitwiseXor($one)];
        yield 'shift left' => [fn () => $one->shiftLeft($huge)];
        yield 'shift right' => [fn () => $huge->shiftRight($one)];
        yield 'negative shift left' => [fn () => $one->shiftLeft(new IntLiteralType(-1))];
        yield 'negative shift right' => [fn () => $one->shiftRight(new IntLiteralType(-1))];
    }
}
