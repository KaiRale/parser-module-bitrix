<?php

namespace anapril\parsermodule\Parser;

interface ParserInterface
{
    public function parse(string $xmlFilePath): array;
}