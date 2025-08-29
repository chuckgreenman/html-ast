<?php

namespace HtmlAst\Tests\Node;

use HtmlAst\Node\ElementNode;
use HtmlAst\Node\TextNode;
use PHPUnit\Framework\TestCase;

class NodeTest extends TestCase
{
    public function test_can_create_html_ast_structure(): void
    {
        $html = new ElementNode('html');
        $body = new ElementNode('body');
        $h1 = new ElementNode('h1');
        $h1Text = new TextNode('Hello AST');
        $p = new ElementNode('p', ['class' => 'test']);
        $pText = new TextNode('This is a test page for the HTML Abstract Syntax Tree parser.');

        $html->addChild($body);
        $body->addChild($h1);
        $h1->addChild($h1Text);
        $body->addChild($p);
        $p->addChild($pText);

        $this->assertEquals('element', $html->getType());
        $this->assertEquals('body', $body->getTagName());
        $this->assertCount(1, $html->getChildren());
        $this->assertCount(2, $body->getChildren());
        $this->assertEquals('test', $p->getAttribute('class'));
        
        $this->assertSame($html, $body->getParent());
        $this->assertSame($body, $h1->getParent());
        $this->assertSame($body, $p->getParent());
        
        $this->assertEquals('Hello AST', $h1Text->getContent());
        $this->assertEquals('This is a test page for the HTML Abstract Syntax Tree parser.', $pText->getContent());
    }
}
