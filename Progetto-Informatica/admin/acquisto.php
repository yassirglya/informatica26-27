<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Acquisti</title>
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
                <a class="btn btn-outline-primary" href="acquisto.php?scelta=listaAcquisti" role="button">Lista Acquisti</a>
                <a class="btn btn-outline-primary" href="acquisto.php?scelta=formNuovoAcquisto" role="button">Nuovo Acquisto</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Acquisti dei Clienti</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = "listaAcquisti";
                switch($sc){
                    case "listaAcquisti":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT ac.ID_Acquisto, ac.Data_Acquisto, c.Nome AS nomeCliente, c.Cognome, a.Nome AS nomeArticolo, a.Marca, ac.Quantita, ac.Prezzo_Unitario
                                FROM ACQUISTO AS ac, CLIENTE AS c, ARTICOLO AS a
                                WHERE ac.ID_Cliente = c.ID_Cliente
                                    AND ac.ID_Articolo = a.ID_Articolo
                                ORDER BY ac.Data_Acquisto DESC, ac.ID_Acquisto DESC";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Acquisti presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Data</th>
                                    <th scope="col">Cliente</th>
                                    <th scope="col">Articolo</th>
                                    <th scope="col">Quantità</th>
                                    <th scope="col">Prezzo unitario</th>
                                    <th scope="col">Totale</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    $totale = $record['Quantita'] * $record['Prezzo_Unitario'];
                                    echo('<tr>
                                        <th scope="row">'.$record['ID_Acquisto'].'</th>
                                        <td>'.$record['Data_Acquisto'].'</td>
                                        <td>'.$record['Cognome'].' '.$record['nomeCliente'].'</td>
                                        <td>'.$record['nomeArticolo'].' - '.$record['Marca'].'</td>
                                        <td>'.$record['Quantita'].'</td>
                                        <td>€'.number_format($record['Prezzo_Unitario'], 2).'</td>
                                        <td>€'.number_format($totale, 2).'</td>
                                        <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="acquisto.php?scelta=cancellaAcquisto&idAcquisto='.$record['ID_Acquisto'].'"><i class="bi bi-trash2-fill"></i></a></td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun acquisto presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovoAcquisto":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        ?>
                        <!-- form per registrare un nuovo acquisto: diminuisce la quantità in magazzino -->
                        <form>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputIdCliente" class="form-label">Cliente</label>
                                        <select class="form-select" id="inputIdCliente" name="inputIdCliente" aria-label="Selezione del cliente">
                                            <?php
                                                $sql = "SELECT ID_Cliente, Nome, Cognome FROM CLIENTE ORDER BY Cognome, Nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['ID_Cliente'].'">'.$record['Cognome'].' '.$record['Nome'].'</option>');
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
                                                $sql = "SELECT ID_Articolo, Nome, Marca, Prezzo, Quantita_Magazzino FROM ARTICOLO ORDER BY Nome";
                                                $rs = $db->query($sql);
                                                while($record = $rs->fetch_assoc()){
                                                    echo('<option value="'.$record['ID_Articolo'].'">'.$record['Nome'].' - '.$record['Marca'].' (€'.number_format($record['Prezzo'], 2).', disponibili: '.$record['Quantita_Magazzino'].')</option>');
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputData" class="form-label">Data dell acquisto</label>
                                        <input type="date" class="form-control" id="inputData" name="inputData" value="<?php echo(date("Y-m-d")); ?>" required>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="inputQuantita" class="form-label">Quantità</label>
                                        <input type="number" class="form-control" id="inputQuantita" name="inputQuantita" min="1" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciAcquisto">
                                    <button type="submit" class="btn btn-primary">Registra l'acquisto</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        $db->close();
                        break;
                    }
                    case "inserisciAcquisto":{
                        $idCliente = $_REQUEST['inputIdCliente'];
                        $idArticolo = $_REQUEST['inputIdArticolo'];
                        $data = $_REQUEST['inputData'];
                        $quantita = $_REQUEST['inputQuantita'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // 1) leggo prezzo e quantità disponibile dell'articolo
                        $sql = "SELECT Prezzo, Quantita_Magazzino FROM ARTICOLO WHERE ID_Articolo=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idArticolo);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        $articolo = $rs->fetch_assoc();

                        if($quantita > $articolo['Quantita_Magazzino']){
                            // 2a) non ci sono abbastanza pezzi
                            echo('<div class="alert alert-warning text-center"><h3>Quantità non disponibile</h3><h5>In magazzino ci sono solo '.$articolo['Quantita_Magazzino'].' pezzi</h5></div>');
                        }
                        else{
                            // 2b) registro l'acquisto con il prezzo attuale dell'articolo
                            $prezzoUnitario = $articolo['Prezzo'];
                            $sql = "INSERT INTO ACQUISTO(ID_Cliente, ID_Articolo, Data_Acquisto, Quantita, Prezzo_Unitario) VALUES(?,?,?,?,?)";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("iisid", $idCliente, $idArticolo, $data, $quantita, $prezzoUnitario);

                            if($stmt->execute()){
                                // 3) diminuisco la quantità dell'articolo in magazzino
                                $sql = "UPDATE ARTICOLO SET Quantita_Magazzino = Quantita_Magazzino - ? WHERE ID_Articolo = ?";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("ii", $quantita, $idArticolo);
                                $stmt->execute();

                                echo('<div class="alert alert-success text-center"><h3>Acquisto registrato, magazzino aggiornato</h3><h5>Verifica in Lista Acquisti</h5></div>');
                            }
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in registrazione acquisto</h3></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "cancellaAcquisto":{
                        $idAcquisto = $_REQUEST['idAcquisto'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        // 1) leggo articolo e quantità dell'acquisto da cancellare
                        $sql = "SELECT ID_Articolo, Quantita FROM ACQUISTO WHERE ID_Acquisto=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idAcquisto);
                        $stmt->execute();
                        $rs = $stmt->get_result();
                        $acquisto = $rs->fetch_assoc();

                        if($acquisto == null){
                            echo('<div class="alert alert-warning text-center"><h3>Acquisto non trovato</h3></div>');
                        }
                        else{
                            $idArticolo = $acquisto['ID_Articolo'];
                            $quantita = $acquisto['Quantita'];

                            // 2) cancello l'acquisto
                            $sql = "DELETE FROM ACQUISTO WHERE ID_Acquisto=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idAcquisto);

                            if($stmt->execute()){
                                // 3) rimetto in magazzino i pezzi dell'acquisto cancellato
                                $sql = "UPDATE ARTICOLO SET Quantita_Magazzino = Quantita_Magazzino + ? WHERE ID_Articolo = ?";
                                $stmt = $db->prepare($sql);
                                $stmt->bind_param("ii", $quantita, $idArticolo);
                                $stmt->execute();

                                echo('<div class="alert alert-success text-center"><h3>Acquisto cancellato, magazzino aggiornato</h3><h5>Verifica in Lista Acquisti</h5></div>');
                            }
                            else
                                echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione acquisto</h3></div>');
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
