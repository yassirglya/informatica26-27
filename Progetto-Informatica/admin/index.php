<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin - Magazzino</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    </head>
    <body>
        <div class="container mt-3 mb-3">
            <h1><p class="text-center">Magazzino Ricambi Auto</p></h1>
            <!-- INIZIO della NAVBAR -->
            <?php scriviNavBarAdmin(); ?>
            <!-- FINE NAVBAR -->

            <!-- INIZIO PAGINA DINAMICA -->
            <div class="alert alert-primary"><h1>Giacenze di Magazzino</h1></div>
            <?php
                $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                $sql = "SELECT * FROM ARTICOLO ORDER BY Nome";
                $rs = $db->query($sql);

                if($rs->num_rows > 0){
                    echo('<p>Le righe rosse hanno meno di 10 pezzi disponibili.</p>
                    <table class="table table-striped">
                        <caption>Articoli presenti: '.$rs->num_rows.'</caption>
                        <thead>
                            <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Quantità</th>
                            </tr>
                        </thead>
                        <tbody>');
                        while($record = $rs->fetch_assoc()){
                            if($record['Quantita_Magazzino'] < 10) $classe = "table-danger"; else $classe = "";
                            echo('<tr class="'.$classe.'">
                                <th scope="row">'.$record['ID_Articolo'].'</th>
                                <td>'.$record['Nome'].'</td>
                                <td>'.$record['Marca'].'</td>
                                <td>'.$record['Categoria'].'</td>
                                <td>€'.number_format($record['Prezzo'], 2).'</td>
                                <td>'.$record['Quantita_Magazzino'].'</td>
                            </tr>');
                        }
                        echo('</tbody>
                    </table>');
                }
                else{
                    echo('<div class="alert alert-warning" role="alert"><h4>Nessun articolo presente!</h4></div>');
                }
                $db->close();
            ?>
            <!-- FINE PAGINA DINAMICA -->
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
