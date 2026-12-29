<?php
    // Se una query da errore PHP non si blocca: execute() restituisce false
    mysqli_report(MYSQLI_REPORT_OFF);

    // Dati per collegarsi al database
    $DB_HOST = "localhost";
    $DB_USER = "root";
    $DB_PASSWORD = "";
    $DB_NAME = "magazzino_ricambi";

    // Menu della parte ADMIN (gestione del magazzino)
    function scriviNavBarAdmin(){
        echo('<ul class="nav nav-pills justify-content-center mb-3">
                <li class="nav-item"><a class="nav-link" href="../admin/index.php">Magazzino</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/articolo.php">Articoli</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/fornitore.php">Fornitori</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/cliente.php">Clienti</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/fornitura.php">Forniture</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/acquisto.php">Acquisti</a></li>
                <li class="nav-item"><a class="nav-link" href="../php/index.php">Vai al Catalogo</a></li>
            </ul>');
    }

    // Menu della parte PUBBLICA (catalogo per i clienti)
    function scriviNavBar(){
        echo('<ul class="nav nav-pills justify-content-center mb-3">
                <li class="nav-item"><a class="nav-link" href="../php/index.php">Catalogo</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/index.php">Area Admin</a></li>
            </ul>');
    }
?>
