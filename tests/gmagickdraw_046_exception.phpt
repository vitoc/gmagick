--TEST--
Test that GmagickDraw throws GmagickDrawException
--SKIPIF--
<?php require_once(dirname(__FILE__) . '/skipif.inc'); ?>
--FILE--
<?php

$draw = new GmagickDraw();
try {
    $draw->setFontFamily('');
    echo "GmagickDrawException was not thrown\n";
} catch (GmagickDrawException $e) {
    echo $e->getMessage(), "\n";
}

echo "Ok";
?>
--EXPECT--
Can not set empty font family
Ok
