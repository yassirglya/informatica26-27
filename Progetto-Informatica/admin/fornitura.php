<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Forniture</title>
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
                <a class="btn btn-outline-primary" href="fornitura.php?scelta=listaForniture" role="button">Lista Forniture</a>
                <a class="btn btn-outline-primary" href="fornitura.php?scelta=formNuovaFornitura" role="button">Nuova Fornitura</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Forniture dai Fornitori</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = "listaForniture";
                switch($sc){
                    case "listaForniture":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT f.ID_Fornitura, f.Data_Fornitura, fo.Nome_Azienda, a.Nome AS nomeArticolo, a.Marca, f.Quantita, f.Prezzo_Acquisto
                                FROM FORNITURA AS f, FORNITORE AS fo, ARTICOLO AS a
                                WHERE f.ID_Fornitore = fo.ID_Fornitore
                                    AND f.ID_Articolo = a.ID_Articolo
                                ORDER BY f.Data_Fornitura DESC, f.ID_Fornitura DESC";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Forniture presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">Fornitore</th>
                                    <th scope="col">Articolo</th>
                                    <th scope="col">Quantità</th>
                                    <th scope="col">Prezzo di acquisto</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['ID_Fornitura'].'</th>
                                        <td>'.$record['Data_Fornitura'].'</td>
                                        <td>'.$record['Nome_Azienda'].'</td>
                                        <td>'.$record['nomeArticolo'].' - '.$record['Marca'].'</td>
                                        <td>'.$record['Quantita'].'</td>
                                        <td>€'.number_format($record['Prezzo_Acquisto'], 2).'</td>
                                        <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="fornitura.php?scelta=cancellaFornitura&idFornitura='.$record['ID_Fornitura'].'"><i class="bi bi-trash2-fill"></i></a></td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessuna fornitura presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovaFornitura":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        ?>
                        <!-- form per registrare una nuova fornitura: aumenta la quantità in magazzino -->
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIdFornitore" class="form-label">Fornitore</label>
                                        <select class="form-select" id="inputIdFornitore" name="inputIdFornitore" aria-label="Selezione del fornitore">
                                            <?php
                                                $sql = "SELECT ID_Fornitore, Nome_Azienda FROM FORNITORE ORDER BY Nome_Azienda";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['ID_Fornitore'].'">'.$record['Nome_Azienda'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIdArticolo" class="form-label">Articolo</label>
                                        <select class="form-select" id="inputIdArticolo" name="inputIdArticolo" aria-label="Selezione dell articolo">
                                            <?php
                                                $sql = "SELECT ID_Articolo, Nome, Marca FROM ARTICOLO ORDER BY Nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['ID_Articolo'].'">'.$record['Nome'].' - '.$record['Marca'].'</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputData" class="form-label">Data della fornitura</label>
                                        <input type="date" class="form-control" id="inputData" name="inputData" value="<?php echo(date("Y-m-d")); ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputQuantita" class="form-label">Quantità</label>
                                        <input type="number" class="form-control" id="inputQuantita" name="inputQuantita" min="1" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputPrezzo" class="form-label">Prezzo di acquisto (per pezzo)</label>
                                        <input type="number" class="form-control" id="inputPrezzo" name="inputPrezzo" min="0" step="0.01" placeholder="es. 4.50" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciFornitura">
                                    <button type="submit" class="btn btn-primary">Registra la fornitura</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "inserisciFornitura":{
                        $idFornitore = $_REQUEST['inputIdFornitore'];
                        $idArticolo = $_REQUEST['inputIdArticolo'];
                        $data = $_REQUEST['inputData'];
                        $quantita = $_REQUEST['inputQuantita'];
                        $prezzo = $_REQUEST['inputPrezzo'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // 1) registro la fornitura
                        $sql = "INSERT INTO FORNITURA(ID_Fornitore, ID_Articolo, Data_Fornitura, Quantita, Prezzo_Acquisto) VALUES(?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("iisid", $idFornitore, $idArticolo, $data, $quantita, $prezzo);

                        if($stmt->execute()){
                            // 2) aumento la quantità dell'articolo in magazzino
                            $sql = "UPDATE ARTICOLO SET Quantita_Magazzino = Quantita_Magazzino + ? WHERE ID_Articolo = ?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("ii", $quantita, $idArticolo);
                            $stmt->execute();

                            echo('<div class="alert alert-success text-center"><h3>Fornitura registrata, magazzino aggiornato</h3><h5>Verifica in Lista Forniture</h5></div>');
                        }
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in registrazione fornitura</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaFornitura":{
                        $idFornitura = $_REQUEST['idFornitura'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // 1) leggo articolo e quantità della fornitura da cancellare
                        $sql = "SELECT ID_Articolo, Quantita FROM FORNITURA WHERE ID_Fornitura=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idFornitura);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        $fornitura = $rs->fetch_assoc();

                        if($fornitura == null){
                            echo('<div class="alert alert-warning text-center"><h3>Fornitura non trovata</h3></div>');
                        }
                        else{
                            $idArticolo = $fornitura['ID_Articolo'];
                            $quantita = $fornitura['Quantita'];

                            // 2) leggo la quantità attuale dell'articolo in magazzino
                            $sql = "SELECT Quantita_Magazzino FROM ARTICOLO WHERE ID_Articolo=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idArticolo);
                            $stmt->execute();
                            $rs = $stmt->get_result();
                            $articolo = $rs->fetch_assoc();

                            if($articolo['Quantita_Magazzino'] < $quantita){
                                // alcuni pezzi di questa fornitura sono già stati venduti
                                echo('<div class="alert alert-warning text-center"><h3>Fornitura non cancellabile</h3><h5>Alcuni pezzi di questa fornitura sono già stati venduti</h5></div>');
                            }
                            else{
                                // 3) cancello la fornitura
                                $sql = "DELETE FROM FORNITURA WHERE ID_Fornitura=?";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("i", $idFornitura);

                                if($stmt->execute()){
                                    // 4) tolgo dal magazzino i pezzi della fornitura cancellata
                                    $sql = "UPDATE ARTICOLO SET Quantita_Magazzino = Quantita_Magazzino - ? WHERE ID_Articolo = ?";
                                    $stmt = $db->prepare($sql);
                                    $stmt->bind_param("ii", $quantita, $idArticolo);
                                    $stmt->execute();

                                    echo('<div class="alert alert-success text-center"><h3>Fornitura cancellata, magazzino aggiornato</h3><h5>Verifica in Lista Forniture</h5></div>');
                                }
                                else
                                    echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione fornitura</h3></div>');
                            }
                        }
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
