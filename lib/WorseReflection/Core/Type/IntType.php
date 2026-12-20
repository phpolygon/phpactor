<?php

namespace Phpactor\WorseReflection\Core\Type;

use Phpactor\WorseReflection\Core\Type;

class IntType extends NumericType implements BitwiseOperable, HasEmptyType
{
    public function toPhpString(): string
    {
        return 'int';
    }

    public function shiftRight(Type $right): Type
    {
        if ($right instanceof IntType && $right instanceof Literal && $this instanceof Literal) {
            // hex, octal and binary literals beyond PHP_INT_MAX are floats
            if (!is_int($this->value()) || !is_int($right->value())) {
                return new IntType();
            }

            // PHP throws an ArithmeticError for negative shifts
            if ($right->value() < 0) {
                return new IntType();
            }

            return $this->withValue($this->value() >> $right->value());
        }

        return new BooleanType();
    }

    public function shiftLeft(Type $right): Type
    {
        if ($right instanceof IntType && $right instanceof Literal && $this instanceof Literal) {
            // hex, octal and binary literals beyond PHP_INT_MAX are floats
            if (!is_int($this->value()) || !is_int($right->value())) {
                return new IntType();
            }

            // PHP throws an ArithmeticError for negative shifts
            if ($right->value() < 0) {
                return new IntType();
            }

            return $this->withValue($this->value() << $right->value());
        }

        return new BooleanType();
    }

    public function bitwiseXor(Type $right): Type
    {
        if ($right instanceof IntType && $right instanceof Literal && $this instanceof Literal) {
            // hex, octal and binary literals beyond PHP_INT_MAX are floats
            if (!is_int($this->value()) || !is_int($right->value())) {
                return new IntType();
            }

            return $this->withValue($this->value() ^ $right->value());
        }

        return new BooleanType();
    }

    public function bitwiseOr(Type $right): Type
    {
        if ($right instanceof IntType && $right instanceof Literal && $this instanceof Literal) {
            // hex, octal and binary literals beyond PHP_INT_MAX are floats
            if (!is_int($this->value()) || !is_int($right->value())) {
                return new IntType();
            }

            return $this->withValue($this->value() | $right->value());
        }

        return new BooleanType();
    }

    public function bitwiseAnd(Type $right): Type
    {
        if ($right instanceof IntType && $right instanceof Literal && $this instanceof Literal) {
            // hex, octal and binary literals beyond PHP_INT_MAX are floats
            if (!is_int($this->value()) || !is_int($right->value())) {
                return new IntType();
            }

            return $this->withValue($this->value() & $right->value());
        }

        return new BooleanType();
    }

    public function bitwiseNot(): Type
    {
        if ($this instanceof Literal) {
            $value = $this->value();

            return is_int($value) ? $this->withValue(~$value) : new IntType();
        }

        return $this;
    }

    public function emptyType(): Type
    {
        return new IntLiteralType(0);
    }
}
