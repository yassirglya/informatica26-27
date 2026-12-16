<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Articoli</title>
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
                <a class="btn btn-outline-primary" href="articolo.php?scelta=listaArticoli" role="button">Lista Articoli</a>
                <a class="btn btn-outline-primary" href="articolo.php?scelta=formNuovoArticolo" role="button">Nuovo Articolo</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Gestione Articoli</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = "listaArticoli";
                switch($sc){
                    case "listaArticoli":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM ARTICOLO ORDER BY Nome";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Articoli presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Descrizione</th>
                                    <th scope="col">Marca</th>
                                    <th scope="col">Categoria</th>
                                    <th scope="col">Prezzo</th>
                                    <th scope="col">Quantità</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['ID_Articolo'].'</th>
                                        <td>'.$record['Nome'].'</td>
                                        <td>'.$record['Descrizione'].'</td>
                                        <td>'.$record['Marca'].'</td>
                                        <td>'.$record['Categoria'].'</td>
                                        <td>€'.number_format($record['Prezzo'], 2).'</td>
                                        <td>'.$record['Quantita_Magazzino'].'</td>
                                        <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="articolo.php?scelta=cancellaArticolo&idArticolo='.$record['ID_Articolo'].'"><i class="bi bi-trash2-fill"></i></a></td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun articolo presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovoArticolo":{
                        ?>
                        <!-- form per l'inserimento di un nuovo articolo -->
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputNome" class="form-label">Nome</label>
                                        <input type="text" class="form-control" id="inputNome" name="inputNome" maxlength="100" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputDescrizione" class="form-label">Descrizione</label>
                                        <input type="text" class="form-control" id="inputDescrizione" name="inputDescrizione" maxlength="200">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputMarca" class="form-label">Marca</label>
                                        <input type="text" class="form-control" id="inputMarca" name="inputMarca" maxlength="60">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputCategoria" class="form-label">Categoria</label>
                                        <input type="text" class="form-control" id="inputCategoria" name="inputCategoria" maxlength="60">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputQuantita" class="form-label">Quantità iniziale</label>
                                        <input type="number" class="form-control" id="inputQuantita" name="inputQuantita" min="0" value="0" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPrezzo" class="form-label">Prezzo di vendita</label>
                                        <input type="number" class="form-control" id="inputPrezzo" name="inputPrezzo" min="0" step="0.01" placeholder="es. 9.90" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciArticolo">
                                    <button type="submit" class="btn btn-primary">Aggiungi l'articolo</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "inserisciArticolo":{
                        $nome = $_REQUEST['inputNome'];
                        $descrizione = $_REQUEST['inputDescrizione'];
                        $marca = $_REQUEST['inputMarca'];
                        $categoria = $_REQUEST['inputCategoria'];
                        $quantita = $_REQUEST['inputQuantita'];
                        $prezzo = $_REQUEST['inputPrezzo'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO ARTICOLO(Nome, Descrizione, Quantita_Magazzino, Prezzo, Marca, Categoria) VALUES(?,?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("ssidss", $nome, $descrizione, $quantita, $prezzo, $marca, $categoria);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo articolo inserito correttamente</h3><h5>Verifica in Lista Articoli</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo articolo</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaArticolo":{
                        $idArticolo = $_REQUEST['idArticolo'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "DELETE FROM ARTICOLO WHERE ID_Articolo=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idArticolo);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Articolo cancellato</h3><h5>Verifica in Lista Articoli</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione articolo</h3><h5>Un articolo con forniture o acquisti collegati non si può cancellare</h5></div>');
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
