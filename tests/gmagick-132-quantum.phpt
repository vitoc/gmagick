--TEST--
Test the value of Gmagick::QUANTUM
--SKIPIF--
<?php require_once(dirname(__FILE__) . '/skipif.inc'); ?>
--FILE--
<?php

var_dump(Gmagick::QUANTUM === 2 ** Gmagick::QUANTUM_DEPTH - 1);
?>
--EXPECT--
bool(true)
