<?php

namespace HtmlAst\Parser;

use HtmlAst\Node\Node;

interface ParserInterface
{
    /**
     * Parse HTML content into an AST
     */
    public function parse(string $html): Node;

    /**
     * Parse HTML file into an AST
     */
    public function parseFile(string $filePath): Node;
}
