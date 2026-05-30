<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Komis aut</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1><em>KupAuto!</em> Internetowy Komis Samochodowy</h1>
    </header>

    <main id="blok1">
        <?php
        $conn = mysqli_connect('localhost', 'root', '', 'kupauto');
        $res2 = mysqli_query($conn, "SELECT model, rocznik, przebieg, paliwo, cena, zdjecie FROM samochody WHERE id = 10;");
        while($row = mysqli_fetch_array($res2)) {
            echo "<img src='{$row['zdjecie']}' alt='oferta dnia'>";
            echo "<h4>Oferta Dnia: Toyota {$row['model']}</h4>";
            echo "<p>Rocznik: {$row['rocznik']}, przebieg: {$row['przebieg']}, rodzaj paliwa: {$row['paliwo']}</p>";
            echo "<h4>Cena: {$row['cena']}</h4>";
        }
        ?>
    </main>

    <main id="blok2">
        <h2>Oferty Wyróżnione</h2>
        <?php
        $res3 = mysqli_query($conn, "SELECT marki.nazwa, samochody.model, samochody.rocznik, samochody.cena, samochody.zdjecie FROM marki JOIN samochody ON marki.id = samochody.marki_id WHERE samochody.wyrozniony = 1;");
        while($row = mysqli_fetch_array($res3)) {
            echo "<section class='oferta'>";
            echo "<img src='{$row['zdjecie']}' alt='{$row['model']}'>";
            echo "<h4>{$row['nazwa']} {$row['model']}</h4>";
            echo "<p>Rocznik: {$row['rocznik']}</p>";
            echo "<h4>Cena: {$row['cena']}</h4>";
            echo "</section>";
        }
        ?>
    </main>

    <main id="blok3">
        <h2>Wybierz markę</h2>
        <form action="KupAuto.php" method="POST">
            <select name="marka">
                <?php
                $res1 = mysqli_query($conn, "SELECT nazwa FROM marki;");
                while($row = mysqli_fetch_array($res1)) {
                    echo "<option value='{$row['nazwa']}'>{$row['nazwa']}</option>";
                }
                ?>
            </select>
            <button type="submit">Wyszukaj</button>
        </form>
        <?php
        if (!empty($_POST['marka'])) {
            $marka = $_POST['marka'];
            $query4 = "SELECT samochody.model, samochody.cena, samochody.zdjecie FROM samochody JOIN marki ON marki.id = samochody.marki_id WHERE marki.nazwa = '$marka';";
            $res4 = mysqli_query($conn, $query4);
            while($row = mysqli_fetch_array($res4)) {
                echo "<section class='oferta'>";
                echo "<img src='{$row['zdjecie']}' alt='{$row['model']}'>";
                echo "<h4>$marka {$row['model']}</h4>";
                echo "<h4>Cena: {$row['cena']}</h4>";
                echo "</section>";
            }
        }
        mysqli_close($conn);
        ?>
    </main>

    <footer>
        <p>Stronę wykonał: 00000000000</p>
        <p><a href="http://firmy.pl/komis">Znajdź nas także</a></p>
    </footer>
</body>
</html>