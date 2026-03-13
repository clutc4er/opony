<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>OPONY</title>
    <link rel="stylesheet" href="styl1.css">
</head>

<body>

    <?php

    $server = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'opopona';

    $connection = mysqli_connect($server, $user, $password, $database);
    if ($connection = false) {
        echo 'error';
    } else {
        echo 'database is active';
    }

    header("Refresh: 10");
    ?>

    <main>
        <aside>
            <?php
            $connection = mysqli_connect($server, $user, $password, $database);



            $query = "SELECT producent,model, cena, sezon from opony";

            $result = mysqli_query($connection, $query);
            while ($dane = mysqli_fetch_array($result)) {

                if ($dane['sezon'] == "zimowa") {
                    $img = "zima.png";
                } else if ($dane['sezon'] == "letnia") {
                    $img = "lato.png";
                } else {
                    $img = "uniwer.png";
                }

                echo '<div class="opona">
            <img src="' . $img . '" alt="Opona">
            <div>
                <p>' . $dane['producent'] . ' ' . $dane['model'] . '</p>
                <p class="price">Cena: ' . $dane['cena'] . '</p>
            </div>
          </div>';
            }

            ?>
        </aside>


        <div class="prawa">

            <?php
            $connection = mysqli_connect($server, $user, $password, $database);

            $query1 = "SELECT producent,model,sezon,cena FROM `opony` WHERE nr_kat = 9";

            $resul = mysqli_query($connection, $query1);

            $dane1 = mysqli_fetch_array($resul);

            echo "<section class='sekcja1'>
                <h2>Opona dnia</h2>

                <img class='duza-opona' src='opona.jpg' alt='Opona'>



                <table class='okak'>
                    <tr>
                        <td>Model</td>
                        <td>$dane1[model]</td>
                    </tr>
                    <tr>
                        <td>Sezon</td>
                        <td>$dane1[sezon]</td>
                    </tr>
                    <tr>
                        <td>Cena</td>
                        <td><strong>$dane1[cena]</strong></td>
                    </tr>
                </table>

            </section>"
                ?>

            <?php
$connection = mysqli_connect($server, $user, $password, $database);

            $query2 = "SELECT zamowienie.id_zam as id,zamowienie.ilosc as ilosc, opony.model as model,opony.cena as cena FROM `zamowienie` inner join opony on zamowienie.nr_kat=opony.nr_kat order by rand() limit 1";

            $resul1 = mysqli_query($connection, $query2);

            $dane2 = mysqli_fetch_array($resul1);
            
            $wartosc = $dane2['ilosc'] * $dane2['cena'];

            echo "<section class='sekcja2'>
                <h2>Najnowsze zamówienie</h2>

                <table class='zamowienie'>
                    <tr>
                        <td>Ilość</td>
                        <td>$dane2[id] $dane2[ilosc] sztuki modelu $dane2[model]</td>
                    </tr>
                    <tr>
                        <td>Wartość</td>
                        <td>$wartosc zł</td>
                    </tr>
                </table>
            </section>";
            ?>
    </main>

    <footer>
        <p>Stronę wykonał: cappucina ballerina</p>
    </footer>

</body>

</html>