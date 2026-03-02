<?php
    include_once '../functions.php';
    $currentURL = $_SERVER['PHP_SELF'];
    $pag = getParam('pag');
    $indexPage = '../index.php?pag='.$pag;
    $action = $_GET['action'] ?? '';
    $indexActive = !$action ? 'active' : '';
    $newActive = $action === 'insert' ? 'active':'';
?>
<header>
    <!-- Fixed navbar -->
    <nav class='navbar navbar-expand-md navbar-dark fixed-top bg-dark'>
        <div class='container-fluid' style="border:1px solid blue">
            <a class='navbar-brand' href='#'>
                <!--Icona-->
                <i class="fa-regular fa-user fa-2xl"></i>
            </a>
            <button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#navbarCollapse'
                    aria-controls='navbarCollapse' aria-expanded='false' aria-label='Toggle navigation'>
                <span class='navbar-toggler-icon'></span>
            </button>
            <div class='collapse navbar-collapse' id='navbarCollapse'>
                <ul class='navbar-nav me-auto mb-2 mb-md-0'>
                    <li class='nav-item'>
                        <a class='nav-link <?php $indexActive ?>' aria-current='page' href='<?=$indexPage?>'>
                            <i class="fa-solid fa-house-chimney"></i>
                            Back</a>
                    </li>
                    <li class='nav-item'>
                        <a class='nav-link <?php $newActive ?>' href='<?= $indexPage ?>?action=insert'>
                            <i class="fa-solid fa-cart-plus"></i>
                            Nuovo</a>
                    </li>
                </ul>

<!-- SOPRA È DEFAULT BOOTSTRAP -->
                <!-- FORM DI RICERCA-->
                <form class='g-3' method="GET" role='search' name="searchForm" id="searchForm">
                    
                    <!-- DIV DI DESTRA-->
                    <div class="row" style="border:1px solid red">
                        
                        <!--<div class="col">
                            <label class ="form-label text-bg-dark" for="orderDir" id="orderDir"> DIR</label>
                        </div>-->
                        <div class="col">
                            <select class="form-select" name="recordsPerPage" id="recordsPerPage" onchange="documents.forms.searchForm.submit()">
                                <option value="">SELECT</option>
                                <?php
                                    foreach($recordsPerPageOption as $v) {
                                        $v = (int) $v;
                                        $selected = $v === $recordsPerPage ? 'selected' : '';
                                        echo "<option $selected value='$v'>$v</option> \n";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-5">
                            <input name="search" value="<?= $search ?>" class='form-control me-2' type='search' placeholder='Search' aria-label='Search'>
                        </div>
                        <div class="col">
                            <button class='btn btn-outline-success' type='submit'>Search</button>
                        </div>
                    </div>
                </form>
<!-- SOTTO È DEFAULT BOOTSTRAP -->
            </div>
        </div>
    </nav>

    <br>
    <br>
    <br>
</header>