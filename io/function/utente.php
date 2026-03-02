<?php
require_once 'html/body.php';
$config = getParam("pag")
?>
<!-- Prima Pagina DOPO Avvenuto Accesso-->
            
<!-- LAVORARE IN QUESTO SPAZIO -->

<div class="w3-container w3-emerald">
    <div class="w3-container w3-center w3-quarter"> <?php require_once 'back.php' ?> </div>
    
    <div class="w3-container w3-center w3-half"><h1> TITOLO </h1></div>
    <div class="w3-container w3-center w3-quarter"> </div> 
</div> 
<br>

<div class="w3-container w3-half"> 
    <div class="w3-container w3-center w3-emerald">
        <h5> Personale </h5>    
    </div>
    
    <div class="w3-container w3-light-green">
        <p class="p1"> Accedi alla tua area personale per gestire le tue riserve </p>
        <p><a href="inventario/dispensa.php?pag=utente" class="w3-button w3-gray w3-hover-emerald"> Accedi </a></p>
    </div>
</div>

<div class="w3-container w3-half"> 
    <div class="w3-container w3-center w3-emerald">
        <h5> Condiviso </h5>    
    </div>
    
    <div class="w3-container w3-light-green">
        <p class="p1"> Inserisci Il Codice Condiviso nella casa per condividere esperienze </p>
        <p><a href="inventario/dispensa.php?value=2" class="w3-button w3-gray w3-hover-emerald"> Accedi </a></p>
    </div>
</div>
        
<?php
require_once 'html/footer.php';
?>