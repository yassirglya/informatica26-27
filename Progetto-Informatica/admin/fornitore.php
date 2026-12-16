<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Fornitori</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Magazzino Ricambi Auto</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarAdmin(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO BOTTONI GESTIONE TABELLA -->
            <div class="container text-end mb-2">
                <a class="btn btn-outline-primary" href="fornitore.php?scelta=listaFornitori" role="button">Lista Fornitori</a>
                <a class="btn btn-outline-primary" href="fornitore.php?scelta=formNuovoFornitore" role="button">Nuovo Fornitore</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Gestione Fornitori</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = "listaFornitori";
                switch($sc){
                    case "listaFornitori":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM FORNITORE ORDER BY Nome_Azienda";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Fornitori presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nome Azienda</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Partita IVA</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['ID_Fornitore'].'</th>
                                        <td>'.$record['Nome_Azienda'].'</td>
                                        <td>'.$record['Indirizzo'].'</td>
                                        <td>'.$record['Telefono'].'</td>
                                        <td>'.$record['Email'].'</td>
                                        <td>'.$record['Partita_IVA'].'</td>
                                        <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="fornitore.php?scelta=cancellaFornitore&idFornitore='.$record['ID_Fornitore'].'"><i class="bi bi-trash2-fill"></i></a></td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun fornitore presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovoFornitore":{
                        ?>
                        <!-- form per l'inserimento di un nuovo fornitore -->
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNomeAzienda" class="form-label">Nome Azienda</label>
                                        <input type="text" class="form-control" id="inputNomeAzienda" name="inputNomeAzienda" maxlength="100" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                        <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" maxlength="150">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputTelefono" class="form-label">Telefono</label>
                                        <input type="text" class="form-control" id="inputTelefono" name="inputTelefono" maxlength="20">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="inputEmail" name="inputEmail" maxlength="100">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPartitaIva" class="form-label">Partita IVA</label>
                                        <input type="text" class="form-control" id="inputPartitaIva" name="inputPartitaIva" maxlength="20">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciFornitore">
                                    <button type="submit" class="btn btn-primary">Aggiungi il fornitore</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "inserisciFornitore":{
                        $nomeAzienda = $_REQUEST['inputNomeAzienda'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];
                        $telefono = $_REQUEST['inputTelefono'];
                        $email = $_REQUEST['inputEmail'];
                        $partitaIva = $_REQUEST['inputPartitaIva'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO FORNITORE(Nome_Azienda, Indirizzo, Telefono, Email, Partita_IVA) VALUES(?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssss", $nomeAzienda, $indirizzo, $telefono, $email, $partitaIva);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo fornitore inserito correttamente</h3><h5>Verifica in Lista Fornitori</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo fornitore</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaFornitore":{
                        $idFornitore = $_REQUEST['idFornitore'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "DELETE FROM FORNITORE WHERE ID_Fornitore=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idFornitore);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Fornitore cancellato</h3><h5>Verifica in Lista Fornitori</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fornitore</h3><h5>Un fornitore con forniture collegate non si può cancellare</h5></div>');
                        $db->close();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
