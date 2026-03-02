<?php
$request = getParam("pag");
$indexPage = '../index.php';
?>
<ul class='navbar-nav me-auto mb-2 mb-md-0'>
    <li class='nav-item'>
        <a class='nav-link <?php $newActive ?>' href='<?= $indexPage ?>'>
            <p class="p1"></p><i class="fa-solid fa-hand-point-left fa-2xl" style="color: rgb(255, 0, 0);"></i> </p>
        </a>
    </li>
</ul>
