<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    #[DataProvider('validNumbers')]
    public function test_accepted_formats_are_stored_the_same_way(string $input): void
    {
        $this->assertSame('923001234567', PhoneNumber::normalize($input));
    }

    public static function validNumbers(): array
    {
        return [
            ['03001234567'],
            ['0300-1234567'],
            ['+923001234567'],
            ['923001234567'],
            [' 0300 1234567 '],
            ['+92 300 1234567'],
            ['۰۳۰۰۱۲۳۴۵۶۷'],
            ['٠٣٠٠-١٢٣٤٥٦٧'],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_other_input_is_rejected(?string $input): void
    {
        $this->assertNull(PhoneNumber::normalize($input));
    }

    public static function invalidNumbers(): array
    {
        return [
            [null],
            [''],
            ['3001234567'],
            ['0300123456'],
            ['030012345678'],
            ['04235761234'],
            ['+913001234567'],
            ['+9203001234567'],
            ['0300123456a'],
            ["\xff\xfe"],
        ];
    }

    public function test_display_format(): void
    {
        $this->assertSame('0300-1234567', PhoneNumber::display('923001234567'));
        $this->assertSame('', PhoneNumber::display(null));
    }
}
