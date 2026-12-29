<?php
echo <<<TEXT
hello
TEXT;
?>
<p>after echo</p>
<?php
$message = <<<'TEXT'
hello
TEXT;
?>
<p>after assignment</p>
<?= <<<TEXT
hello
TEXT
?>
<p>after short echo</p>
<?php
echo "prefix " . <<<'TEXT'
hello
TEXT;
?>
<p>after concatenation</p>
<?php echo $message; ?>
<p>ordinary echo</p>
