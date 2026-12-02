<?php

namespace Tests\Unit;

use App\Models\Pelanggan;
use PHPUnit\Framework\TestCase;

class PelangganWaNormalizationTest extends TestCase
{
    public function test_it_normalizes_indonesian_whatsapp_numbers_consistently(): void
    {
        $this->assertSame('6281234567890', Pelanggan::normalizeWaNumber('0812-3456-7890'));
        $this->assertSame('6285123296071', Pelanggan::normalizeWaNumber('+62 851 2329 6071'));
        $this->assertSame('628123456789', Pelanggan::normalizeWaNumber('8123456789'));
        $this->assertSame('62895634751493', Pelanggan::normalizeWaNumber('62895634751493'));
        $this->assertSame('', Pelanggan::normalizeWaNumber(''));
        $this->assertSame('', Pelanggan::normalizeWaNumber(null));
    }
}
