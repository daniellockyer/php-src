--TEST--
nl2br() preserves mixed line endings and embedded NULs in long strings
--FILE--
<?php
foreach ([63, 64, 65, 256] as $len) {
    $text = str_repeat("a\0", intdiv($len, 2)) . str_repeat("b", $len % 2);
    foreach (["\n", "\r", "\r\n", "\n\r", "\r\n\r", "\n\n\r\r", "\r\n\n\r"] as $breaks) {
        foreach ([$text . $breaks, $breaks . $text, "\n" . $text . $breaks . $text . "\r"] as $input) {
            foreach ([true, false] as $xhtml) {
                $expected = preg_replace('/\r\n|\n\r|[\r\n]/', ($xhtml ? '<br />' : '<br>') . '$0', $input);
                if (nl2br($input, $xhtml) !== $expected) {
                    echo "Mismatch: ", bin2hex($input), "\n";
                }
            }
        }
    }
}
echo "Done\n";
?>
--EXPECT--
Done
