<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Clienti</title>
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
                <a class="btn btn-outline-primary" href="cliente.php?scelta=listaClienti" role="button">Lista Clienti</a>
                <a class="btn btn-outline-primary" href="cliente.php?scelta=formNuovoCliente" role="button">Nuovo Cliente</a>
            </div>
            <!-- FINE BOTTONI GESTIONE TABELLA -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Gestione Clienti</h1></div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = "listaClienti";
                switch($sc){
                    case "listaClienti":{
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM CLIENTE ORDER BY Cognome, Nome";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <caption>Clienti presenti: '.$rs->num_rows.'</caption>
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Cognome</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Indirizzo</th>
                                    <th scope="col" class="text-center">Gestisci</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['ID_Cliente'].'</th>
                                        <td>'.$record['Nome'].'</td>
                                        <td>'.$record['Cognome'].'</td>
                                        <td>'.$record['Telefono'].'</td>
                                        <td>'.$record['Email'].'</td>
                                        <td>'.$record['Indirizzo'].'</td>
                                        <td class="text-center"><a class="btn btn-outline-danger btn-lg" href="cliente.php?scelta=cancellaCliente&idCliente='.$record['ID_Cliente'].'"><i class="bi bi-trash2-fill"></i></a></td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Nessun cliente presente!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    case "formNuovoCliente":{
                        ?>
                        <!-- form per l'inserimento di un nuovo cliente -->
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
                                        <label for="inputCognome" class="form-label">Cognome</label>
                                        <input type="text" class="form-control" id="inputCognome" name="inputCognome" maxlength="100" required>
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
                                        <label for="inputIndirizzo" class="form-label">Indirizzo</label>
                                        <input type="text" class="form-control" id="inputIndirizzo" name="inputIndirizzo" maxlength="150">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-center">
                                    <input type="hidden" name="scelta" value="inserisciCliente">
                                    <button type="submit" class="btn btn-primary">Aggiungi il cliente</button>
                                </div>
                            </div>
                        </form>
                        <?php
                        break;
                    }
                    case "inserisciCliente":{
                        $nome = $_REQUEST['inputNome'];
                        $cognome = $_REQUEST['inputCognome'];
                        $telefono = $_REQUEST['inputTelefono'];
                        $email = $_REQUEST['inputEmail'];
                        $indirizzo = $_REQUEST['inputIndirizzo'];

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "INSERT INTO CLIENTE(Nome, Cognome, Telefono, Email, Indirizzo) VALUES(?,?,?,?,?)";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("sssss", $nome, $cognome, $telefono, $email, $indirizzo);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Nuovo cliente inserito correttamente</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in aggiunta nuovo cliente</h3></div>');
                        $db->close();
                        break;
                    }
                    case "cancellaCliente":{
                        $idCliente = $_REQUEST['idCliente'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "DELETE FROM CLIENTE WHERE ID_Cliente=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idCliente);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Cliente cancellato</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione cliente</h3><h5>Un cliente con acquisti collegati non si può cancellare</h5></div>');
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
