<?php

namespace Prgayman\Zatca\Test\Unit;

use Prgayman\Zatca\Zatca;
use Prgayman\Zatca\Test\TestCase;

class ZatcaTest extends TestCase
{
    /** 
     * @test 
     * */
    public function shouldBase64()
    {
        $base64 = (new Zatca)->sellerName('Zatca')
            ->vatRegistrationNumber("123456789123456")
            ->timestamp("2021-12-01T14:00:09Z")
            ->totalWithVat('100.00')
            ->vatTotal('15.00')
            ->toBase64();

        $this->assertEquals('AQVaYXRjYQIPMTIzNDU2Nzg5MTIzNDU2AxQyMDIxLTEyLTAxVDE0OjAwOjA5WgQGMTAwLjAwBQUxNS4wMA==', $base64);
    }

    /** 
     * @test 
     * */
    public function shouldBase64eAsArabic()
    {
        $base64 = (new Zatca)->sellerName('ايمن')
            ->vatRegistrationNumber("123456789123456")
            ->timestamp("2021-12-01T14:00:09Z")
            ->totalWithVat('100.00')
            ->vatTotal('15.00')
            ->toBase64();

        $this->assertEquals(
            'AQjYp9mK2YXZhgIPMTIzNDU2Nzg5MTIzNDU2AxQyMDIxLTEyLTAxVDE0OjAwOjA5WgQGMTAwLjAwBQUxNS4wMA==',
            $base64
        );
    }

    /** 
     * @test 
     * */
    public function shouldTLV()
    {
        $tlv = (new Zatca)->sellerName('Zatca')
            ->vatRegistrationNumber("123456789123456")
            ->timestamp("2021-12-01T14:00:09Z")
            ->totalWithVat('100.00')
            ->vatTotal('15.00')
            ->toTLV();

        $this->assertEquals(
            'AQVaYXRjYQIPMTIzNDU2Nzg5MTIzNDU2AxQyMDIxLTEyLTAxVDE0OjAwOjA5WgQGMTAwLjAwBQUxNS4wMA==',
            base64_encode($tlv)
        );
    }

    /**
     * @test
     */
    public function shouldThrowExpectionWithWrongData()
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Zatca)->sellerName('Zatca')
            ->vatRegistrationNumber("123456789123456")
            ->toBase64();
    }

    /**
     * The payload carries a "Z" (UTC) marker, so the tag 3 value has to be the
     * same instant no matter which timezone the application runs in.
     *
     * @test
     */
    public function shouldKeepTheTimestampInUtcWhenTheApplicationTimezoneIsNotUtc()
    {
        $defaultTimezone = date_default_timezone_get();

        try {
            date_default_timezone_set('Asia/Riyadh');

            $base64 = (new Zatca)->sellerName('Zatca')
                ->vatRegistrationNumber("123456789123456")
                ->timestamp("2021-12-01T14:00:09Z")
                ->totalWithVat('100.00')
                ->vatTotal('15.00')
                ->toBase64();

            $this->assertEquals('AQVaYXRjYQIPMTIzNDU2Nzg5MTIzNDU2AxQyMDIxLTEyLTAxVDE0OjAwOjA5WgQGMTAwLjAwBQUxNS4wMA==', $base64);
        } finally {
            date_default_timezone_set($defaultTimezone);
        }
    }
}
