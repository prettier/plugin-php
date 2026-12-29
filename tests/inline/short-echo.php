<?= $this->input('before') ?><?=$this->numeric('value');?><?=$this->input('after') ?>
<?php
$a = 'a';
$b = 'b';
?>
<?= $a ?><?= $b ?>
<?= $a ?><?php $b = 1; ?>
