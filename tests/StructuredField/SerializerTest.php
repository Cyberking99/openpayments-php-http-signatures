<?php

declare(strict_types=1);

namespace HttpMessageSignatures\Tests\StructuredField;

use HttpMessageSignatures\StructuredField\Item;
use HttpMessageSignatures\StructuredField\InnerList;
use HttpMessageSignatures\StructuredField\Serializer;
use HttpMessageSignatures\StructuredField\Token;
use HttpMessageSignatures\StructuredField\ByteSequence;
use PHPUnit\Framework\TestCase;

final class SerializerTest extends TestCase
{
    public function testSerializeItem(): void
    {
        $this->assertEquals('123', Serializer::serializeItem(new Item(123)));
        $this->assertEquals('123.45', Serializer::serializeItem(new Item(123.45)));
        $this->assertEquals('"foo"', Serializer::serializeItem(new Item("foo")));
        $this->assertEquals('?1', Serializer::serializeItem(new Item(true)));
        $this->assertEquals('foo', Serializer::serializeItem(new Item(new Token("foo"))));
        $this->assertEquals(':Zm9v:', Serializer::serializeItem(new Item(new ByteSequence("foo"))));
    }

    public function testSerializeItemWithParameters(): void
    {
        $item = new Item("foo", ["a" => 1, "b" => true, "c" => new Token("bar")]);
        $this->assertEquals('"foo";a=1;b;c=bar', Serializer::serializeItem($item));
    }

    public function testSerializeInnerList(): void
    {
        $list = new InnerList([
            new Item(new Token("a")),
            new Item(new Token("b"))
        ], ["p" => 1]);
        $this->assertEquals('(a b);p=1', Serializer::serializeInnerList($list));
    }

    public function testSerializeDictionary(): void
    {
        $dict = [
            "sig1" => new InnerList([
                new Item("@method"),
                new Item("@target-uri")
            ], ["created" => 12345]),
            "keyid" => new Item("test-key")
        ];
        $this->assertEquals('sig1=("@method" "@target-uri");created=12345, keyid="test-key"', Serializer::serializeDictionary($dict));
    }
}
