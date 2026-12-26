<?php
/**
 * Tests for TlsTikka
 */

use PHPUnit\Framework\TestCase;
use Tlstikka\Tlstikka;

class TlstikkaTest extends TestCase {
    private Tlstikka $instance;

    protected function setUp(): void {
        $this->instance = new Tlstikka(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tlstikka::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
