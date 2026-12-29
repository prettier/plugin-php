<?php

// comment 1
try {
    // comment 2
}
// comment 3
catch(Expection $e) {
    // comment 4
}
// comment 5
finally // comment 6
{
    // comment 7
}

// comment 1
try {
    // comment 2
}
// comment 3
finally // comment 4
{
    // comment 5
}

// comment 1
try {
    // comment 2
}
// comment 3
catch(OtherException $e) {
    // comment 4
}
// comment 5
catch(Expection $e) {
    // comment 6
}
// comment 7
finally // comment 8
{
    // comment 9
}
// comment 10

// Comment 1
try { // Comment 2
    // Comment 3
}
    // Comment 4
catch(Exception $e) { // Comment 5
    // Comment 6
}
    // Comment 7
finally { // Comment 8
    // Comment 9
}
// Comment 10

try // Comment
{
    $a =  new Foo();
} catch (Exception $e) {
    $b = new Bar();
} finally // Comment 8
{
    $a = null;
}

try {
    $a = 1;
}

// comment before catch with a blank line before it
catch (Exception $e) {
    $b = 2;
}

// comment before finally with a blank line before it
finally {
    $c = 3;
}

try {
    $a = 1;
} // trailing comment on try closing brace
catch (Exception $e) {
    $b = 2;
} // trailing comment on catch closing brace
finally {
    $c = 3;
}

try {
    $a = 1;
} /* inline comment between try and catch */ catch (Exception $e) {
    $b = 2;
} /* inline comment between catch and finally */ finally {
    $c = 3;
}

try {
    $a = 1;
}
/* own line comment before catch */
catch (Exception $e) {
    $b = 2;
}
/* own line comment before finally */
finally {
    $c = 3;
}
