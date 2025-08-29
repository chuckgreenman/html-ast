<?php

namespace HtmlAst\Parser;

use HtmlAst\Node\Node;
use HtmlAst\Node\ElementNode;
use HtmlAst\Node\TextNode;
use HtmlAst\Node\CommentNode;
use DOMDocument;
use DOMNode;
use DOMElement;
use DOMText;
use DOMComment;

class HtmlParser implements ParserInterface
{
    public function parse(string $html): Node
    {
        $dom = new DOMDocument();
        $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        
        return $this->createNodeFromDom($dom->documentElement);
    }

    public function parseFile(string $filePath): Node
    {
        return $this->parse(file_get_contents($filePath));
    }

    private function createNodeFromDom(DOMNode $domNode): Node
    {
        if ($domNode instanceof DOMElement) {
            $attributes = [];
            foreach ($domNode->attributes as $attr) {
                $attributes[$attr->name] = $attr->value;
            }
            
            $node = new ElementNode($domNode->nodeName, $attributes);
            
            foreach ($domNode->childNodes as $child) {
                if ($child instanceof DOMText) {
                    $content = trim($child->nodeValue);
                    if ($content !== '') {
                        $node->addChild(new TextNode($content));
                    }
                } elseif ($child instanceof DOMComment) {
                    $node->addChild(new CommentNode($child->nodeValue));
                } elseif ($child instanceof DOMElement) {
                    $node->addChild($this->createNodeFromDom($child));
                }
            }
            
            return $node;
        }
        
        if ($domNode instanceof DOMText) {
            return new TextNode(trim($domNode->nodeValue));
        }
        
        if ($domNode instanceof DOMComment) {
            return new CommentNode($domNode->nodeValue);
        }
        
        throw new \RuntimeException('Unsupported DOM node type: ' . get_class($domNode));
    }
}
