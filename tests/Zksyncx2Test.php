<?php
/**
 * Tests for ZKSyncX2
 */

use PHPUnit\Framework\TestCase;
use Zksyncx2\Zksyncx2;

class Zksyncx2Test extends TestCase {
    private Zksyncx2 $instance;

    protected function setUp(): void {
        $this->instance = new Zksyncx2(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Zksyncx2::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
