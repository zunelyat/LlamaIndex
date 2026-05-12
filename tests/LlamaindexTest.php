<?php
/**
 * Tests for LlamaIndex
 */

use PHPUnit\Framework\TestCase;
use Llamaindex\Llamaindex;

class LlamaindexTest extends TestCase {
    private Llamaindex $instance;

    protected function setUp(): void {
        $this->instance = new Llamaindex(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Llamaindex::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
