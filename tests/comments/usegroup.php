<?php

use /* Comment */ some\namespaces\/* Comment */{
    /* Comment */ClassA/* Comment */,
    /* Comment */ ClassB/* Comment */,
    /* Comment */ ClassC /* Comment */ as /* Comment */ C
};

use // Comment
    My\Full\NSname;

use /* Comment */ function Foo\{Bar};

use function /* Comment */ Foo\{Bar /* Comment */, Baz};

use const /* Comment */ Foo\{Bar};

use /* Comment */ \Foo\{ClassA /* Comment */};

use /* One */ /* Two */ Foo\Bar\{ClassA, ClassB};

use // Comment
    Foo\{ClassA};

use
    /* Comment */
    Foo\Bar\{ClassA};

use /* Comment */
    Foo\Bar\{ClassA};

use
    /* Comment */ Foo\Bar\{ClassA, ClassB};

use function
    // Comment
    Foo\{Bar};

use
    /* Comment */
    function Foo\{Bar};

use
    // Comment
    function Foo\{Bar};

use // Comment

    Foo\{ClassA};
