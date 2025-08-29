<?php

namespace HtmlAst\Tests\Parser;

use HtmlAst\Parser\HtmlParser;
use HtmlAst\Node\ElementNode;
use HtmlAst\Node\TextNode;
use PHPUnit\Framework\TestCase;

class HtmlParserTest extends TestCase
{
    public function test_can_parse_hello_ast_html(): void
    {
        $parser = new HtmlParser();
        $ast = $parser->parseFile(__DIR__ . '/../test-pages/hello-ast.html');

        $this->assertInstanceOf(ElementNode::class, $ast);
        $this->assertEquals('html', $ast->getTagName());

        $body = $ast->getChildren()[0];
        $this->assertInstanceOf(ElementNode::class, $body);
        $this->assertEquals('body', $body->getTagName());

        $h1 = $body->getChildren()[0];
        $this->assertInstanceOf(ElementNode::class, $h1);
        $this->assertEquals('h1', $h1->getTagName());
        $this->assertEquals('Hello AST', $h1->getChildren()[0]->getContent());

        $p = $body->getChildren()[1];
        $this->assertInstanceOf(ElementNode::class, $p);
        $this->assertEquals('p', $p->getTagName());
        $this->assertEquals('test', $p->getAttribute('class'));
        $this->assertEquals(
            'This is a test page for the HTML Abstract Syntax Tree parser.',
            $p->getChildren()[0]->getContent()
        );
    }
}
