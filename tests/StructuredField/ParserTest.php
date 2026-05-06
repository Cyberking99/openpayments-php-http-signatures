<?php

declare(strict_types=1);

namespace HttpMessageSignatures\Tests\StructuredField;

use HttpMessageSignatures\StructuredField\Parser;
use HttpMessageSignatures\StructuredField\Item;
use HttpMessageSignatures\StructuredField\InnerList;
use HttpMessageSignatures\StructuredField\Token;
use HttpMessageSignatures\StructuredField\ByteSequence;
use PHPUnit\Framework\TestCase;

final class ParserTest extends TestCase
{
    public function testParseDictionary(): void
    {
        $input = 'sig1=("@method" "@target-uri");created=12345, keyid="test-key"';
        $dict = Parser::parseDictionary($input);

        $sig1 = $dict['sig1'];
        $this->assertInstanceOf(InnerList::class, $sig1);
        $this->assertCount(2, $sig1->items);
        $this->assertEquals('@method', $sig1->items[0]->value);
        $this->assertEquals(12345, $sig1->parameters['created']);

        $keyid = $dict['keyid'];
        $this->assertInstanceOf(Item::class, $keyid);
        $this->assertEquals('test-key', $keyid->value);
    }

    public function testParseBoolean(): void
    {
        $dict = Parser::parseDictionary('a=?1, b=?0');
        $a = $dict['a'];
        $b = $dict['b'];
        $this->assertInstanceOf(Item::class, $a);
        $this->assertInstanceOf(Item::class, $b);
        $this->assertTrue($a->value);
        $this->assertFalse($b->value);
    }

    public function testParseByteSequence(): void
    {
        $dict = Parser::parseDictionary('a=:Zm9v:');
        $a = $dict['a'];
        $this->assertInstanceOf(Item::class, $a);
        $this->assertInstanceOf(ByteSequence::class, $a->value);
        $this->assertEquals('foo', $a->value->data);
    }

    public function testParseNumbers(): void
    {
        $dict = Parser::parseDictionary('a=123, b=123.45');
        $a = $dict['a'];
        $b = $dict['b'];
        $this->assertInstanceOf(Item::class, $a);
        $this->assertInstanceOf(Item::class, $b);
        $this->assertEquals(123, $a->value);
        $this->assertEquals(123.45, $b->value);
    }
}
