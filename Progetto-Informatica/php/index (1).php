<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Catalogo Ricambi Auto</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Magazzino Ricambi Auto</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBar(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Catalogo Ricambi</h1></div>
            <?php
                $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
            ?>
            <!-- form per filtrare i ricambi per categoria -->
            <form class="row mb-3">
                <div class="col-auto">
                    <select class="form-select" name="categoria" aria-label="Selezione della categoria">
                        <option value="">Tutte le categorie</option>
                        <?php
                            $rs = $db->query("SELECT DISTINCT Categoria FROM ARTICOLO ORDER BY Categoria");
                            while($record = $rs->fetch_assoc()){
                                echo('<option value="'.$record['Categoria'].'">'.$record['Categoria'].'</option>');
                            }
                        ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filtra</button>
                </div>
            </form>
            <?php
                if(isset($_REQUEST['categoria']) && $_REQUEST['categoria'] != ""){
                    $categoria = $_REQUEST['categoria'];
                    $sql = "SELECT * FROM ARTICOLO WHERE Categoria=? ORDER BY Nome";
                    $stmt = $db->prepare($sql);
                    $stmt->bind_param("s", $categoria);
                    $stmt->execute();
                    $rs = $stmt->get_result();
                }
                else{
                    $sql = "SELECT * FROM ARTICOLO ORDER BY Nome";
                    $rs = $db->query($sql);
                }

                if($rs->num_rows > 0){
                    echo('<table class="table table-striped">
                        <caption>Ricambi trovati: '.$rs->num_rows.'</caption>
                        <thead>
                            <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">Descrizione</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Disponibilità</th>
                            </tr>
                        </thead>
                        <tbody>');
                        while($record = $rs->fetch_assoc()){
                            if($record['Quantita_Magazzino'] > 0) $disponibilita = "Disponibile"; else $disponibilita = "Esaurito";
                            echo('<tr>
                                <th scope="row">'.$record['Nome'].'</th>
                                <td>'.$record['Descrizione'].'</td>
                                <td>'.$record['Marca'].'</td>
                                <td>'.$record['Categoria'].'</td>
                                <td>€'.number_format($record['Prezzo'], 2).'</td>
                                <td>'.$disponibilita.'</td>
                            </tr>');
                        }
                        echo('</tbody>
                    </table>');
                }
                else{
                    echo('<div class="alert alert-warning" role="alert"><h4>Nessun ricambio trovato!</h4></div>');
                }
                $db->close();
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
