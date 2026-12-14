<?php
/**
 * Tests for ChainPoolKit
 */

use PHPUnit\Framework\TestCase;
use Chainpoolkit\Chainpoolkit;

class ChainpoolkitTest extends TestCase {
    private Chainpoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Chainpoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainpoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
