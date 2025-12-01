<?php
defined('B_PROLOG_INCLUDED') or die();

CModule::AddAutoloadClasses("anapril.parsermodule", [
    'Anapril\ParserModule\ParserModule' => 'lib/ParserModule.php',
    'Anapril\ParserModule\Utils\Helpers' => 'lib/Utils/Helpers.php',
]);

//$parserModule = new Anapril\ParserModule\ParserModule();
//$res = $parserModule->parseDeclaration(
//    $_SERVER['DOCUMENT_ROOT'] .'/local/modules/anapril.parsermodule/lib/Parser/5130593.XML',
//    $_SERVER['DOCUMENT_ROOT'] .'/local/modules/anapril.parsermodule/lib/Parser/4123-24.xml');
//
//\anapril\parsermodule\utils\Helpers::dd($res);
//die();