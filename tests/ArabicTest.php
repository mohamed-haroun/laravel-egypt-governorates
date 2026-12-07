<?php

declare(strict_types=1);

namespace MohamedHaroun\EgyptGovernorates\Tests;

use MohamedHaroun\EgyptGovernorates\Arabic;
use PHPUnit\Framework\TestCase;

final class ArabicTest extends TestCase
{
    public function test_hamza_spellings_fold_together(): void
    {
        $this->assertSame(Arabic::normalize('الإسكندرية'), Arabic::normalize('الاسكندريه'));
        $this->assertSame(Arabic::normalize('أسيوط'), Arabic::normalize('اسيوط'));
        $this->assertSame(Arabic::normalize('آسوان'), Arabic::normalize('اسوان'));
        $this->assertTrue(Arabic::equals('أسيوط', 'اسيوط'));
    }

    public function test_ta_marbuta_and_ya_fold(): void
    {
        $this->assertSame('مدينه', Arabic::normalize('مدينة'));
        $this->assertSame('مصطفي', Arabic::normalize('مصطفى'));
        $this->assertSame('قريه', Arabic::normalize('قرية'));
    }

    public function test_tashkeel_and_tatweel_are_removed(): void
    {
        $this->assertSame('المنوفيه', Arabic::normalize('المنُوفيّة'));
        $this->assertSame('القاهره', Arabic::normalize('القـــاهرة'));
    }

    public function test_arabic_indic_digits_become_ascii(): void
    {
        $this->assertSame('15 مايو', Arabic::normalize('١٥ مايو'));
        $this->assertSame('6 اكتوبر', Arabic::normalize('٦ أكتوبر'));
    }

    public function test_latin_case_and_punctuation_are_normalised(): void
    {
        $this->assertSame('al azbakeyah', Arabic::normalize('  Al Azbakeyah! '));
        $this->assertSame('kafr el sheikh', Arabic::normalize('Kafr-el-Sheikh'));
    }

    public function test_key_drops_the_definite_article(): void
    {
        $this->assertSame('اسكندريه', Arabic::key('الإسكندرية'));
        $this->assertSame(Arabic::key('الإسكندرية'), Arabic::key('اسكندريه'));
        $this->assertSame('قاهره', Arabic::key('القاهرة'));
        $this->assertSame('ال', Arabic::key('ال'), 'A short word keeps its letters.');
    }

    public function test_contains_matches_the_folded_form(): void
    {
        $this->assertTrue(Arabic::contains('الإسكندرية', 'اسكند'));
        $this->assertTrue(Arabic::contains('Al Azbakeyah', 'azbak'));
        $this->assertFalse(Arabic::contains('الجيزة', 'اسكند'));
        $this->assertFalse(Arabic::contains('الجيزة', ''));
        $this->assertSame('', Arabic::normalize(null));
    }
}
