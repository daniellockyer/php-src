--TEST--
rawurldecode() preserves binary prefixes and incomplete escapes
--FILE--
<?php
foreach ([0, 1, 12, 13, 14, 15, 16, 64] as $len) {
    $prefix = substr(str_repeat("a+\0b", 16), 0, $len);
    foreach (['%' => '%', '%A' => '%A', '%00' => "\0", '%zz%2B' => '%zz+', '%20%FF' => " \xff"] as $encoded => $expected) {
        if (rawurldecode($prefix . $encoded) !== $prefix . $expected) {
            echo "Mismatch at $len: $encoded\n";
        }
    }
}
echo "Done\n";
?>
--EXPECT--
Done
