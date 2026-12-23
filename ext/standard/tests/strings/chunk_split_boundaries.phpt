--TEST--
chunk_split() handles full and partial MIME lines and binary separators
--FILE--
<?php
foreach ([75, 76, 77, 151, 152, 153] as $len) {
    $input = substr(str_repeat("a\0b", 51), 0, $len);
    foreach ([[76, "\r\n"], [76, "\0!"], [1, "\0"], [1, ":"], [3, "xyz"]] as [$width, $end]) {
        $expected = implode($end, str_split($input, $width)) . $end;
        if (chunk_split($input, $width, $end) !== $expected) {
            echo "Mismatch: $len $width\n";
        }
    }
}
echo "Done\n";
?>
--EXPECT--
Done
