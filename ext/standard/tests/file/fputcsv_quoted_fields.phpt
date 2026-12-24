--TEST--
fputcsv() preserves fields that need quoting or escaping at different lengths
--FILE--
<?php
$stream = fopen('php://memory', 'w+');
$fields = ['a b', 'a;b', "a\tb", "a\rb", "a\nb", "a\0 b", 'a\\b', "a'b", 'plain'];
$length = fputcsv($stream, $fields, ';', "'", '\\', "\r\n");
rewind($stream);
$line = stream_get_contents($stream);
var_dump($length === strlen($line));
echo json_encode($line), "\n";

foreach ([14, 15, 16, 17, 256] as $len) {
    $prefix = str_repeat('a', $len - 1);
    $fields = [$prefix . "\xff", $prefix . "\0", $prefix . "\xfe", $prefix . 'b'];
    $expected = implode("\xff", [
        "\0$prefix\xff\0", "\0$prefix\0\0\0", "\0$prefix\xfe\0", "{$prefix}b",
    ]) . "\n";
    rewind($stream);
    $length = fputcsv($stream, $fields, "\xff", "\0", "\xfe");
    rewind($stream);
    if (fread($stream, $length) !== $expected) {
        echo "Mismatch at length $len\n";
    }
}
?>
--EXPECT--
bool(true)
"'a b';'a;b';'a\tb';'a\rb';'a\nb';'a\u0000 b';'a\\b';'a''b';plain\r\n"
