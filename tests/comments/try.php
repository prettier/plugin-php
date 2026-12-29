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

try {}
catch(
// comment
Exception
// comment
$foo
// comment
) {}

try {
    foo();
} catch (
    /* header note */
    Exception $foo
    // after var
) {
    bar();
}

try {
    foo();
} catch (/* before */ Exception /* mid */ $foo /* after */) {
    bar();
}

try {
    foo();
} catch (Exception
    // no var comment
) {
    bar();
}

try {
    foo();
} catch (Exception | // mid comment
    RuntimeException $e) {
    bar();
}

try {
    foo();
} catch (Exception // mid comment
    | RuntimeException $e) {
    bar();
}

try {
    foo();
} catch (Exception /* a */ | /* b */ RuntimeException $e) {
    bar();
}

try {
    foo();
} catch /* before paren */ (Exception $e) {
    bar();
}

try {
    foo();
} catch (Exception $e) /* after paren */ {
    bar();
}

try {}
catch (

    /* blank before first */

    Exception $e) {}

try {} catch (Exception


    // blank before var
    $e) {}

try {} catch (Exception
    // var comment

    $e) {}
