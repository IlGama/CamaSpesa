<!-- Pagina DI Accesso-->
            
<!-- LAVORARE IN QUESTO SPAZIO -->
<div class="w3-container w3-center w3-emerald"> <h1> IlGamettoTosto </h1> </div> <br>

<div class="w3-container w3-half"> 
    <div class="w3-container w3-center w3-emerald">
        <h5> Accedi </h5>    
    </div>
    
    <div class="w3-container w3-light-green">
        <form method="post" action="utente_casa.php">
            <div class="imgcontainer">
                <img src="" alt="Avatar" class="avatar">
            </div>
            <p class="w3-center"> Nome Utente
            <input type="mail" class="w3-input w3-center" name="nome_utente"></p>
            <p class="w3-center"> Password
            <input type="password" class="w3-input w3-center" name="password"></p>
            <input type="hidden" name="value" value=1>
            <input type="submit" value="value" class="w3-button w3-center w3-green w3-hover-light-green ">
            <a href="index.php?pag=utente_casa"> log </a>
            <p>  </p>
        </form>
    </div>
</div>

<div class="w3-container w3-half"> 
    <div class="w3-container w3-center w3-emerald">
        <h5> Iscriviti </h5>    
    </div>
    
    <div class="w3-container w3-light-green">
        <p class="p1"> Accedi all'area condivisa per gestire le riserve generali </p>
        <p><a href="inventario/dispensa.php?value=2" class="w3-button w3-gray w3-hover-emerald"> Accedi </a>
        <a href="index.php?pag=utente"> log </a></p>
    </div>
</div>