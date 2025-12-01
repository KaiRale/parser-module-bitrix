<?php

namespace anapril\parsermodule\utils;

class Helpers
{
    public const MODULE_ID = 'anapril.parsermodule';

    // Для дебаггинга
    public static function dd($data, $label = null): void
    {
//        if (!in_array(env('APP_ENV'), ['local', 'dev', 'development'])) {
//            return;
//        }

        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1)[0];
        $caller = basename($backtrace['file']) . ':' . $backtrace['line'];

        ob_start();
        var_dump($data);
        $output = ob_get_clean();

        if (PHP_SAPI === 'cli') {
            echo "\n\033[1;33m" . ($label ? "[$label] " : "") . "($caller)\033[0m\n";
            echo $output . "\n";
        } else {
            echo "<div style='
            background: #1e1e1e; 
            color: #d4d4d4; 
            margin: 10px 0; 
            padding: 15px; 
            border-radius: 5px; 
            border-left: 4px solid #569cd6;
            font-family: Consolas, Monaco, monospace;
            font-size: 13px;
        '>";

            if ($label) {
                echo "<div style='color: #569cd6; font-weight: bold; margin-bottom: 8px;'> $label <small style='color: #6a9955; font-weight: normal;'>($caller)</small></div>";
            } else {
                echo "<div style='color: #6a9955; margin-bottom: 8px;'>$caller</div>";
            }

            echo "<pre style='margin: 0;'>" . $output . "</pre>";
            echo "</div>";
        }

    }
}