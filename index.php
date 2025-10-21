
<?php

function izracunajPDV($iznos) {
    $stopa = 0.22; // 22%

    // Provjera da li je broj numericki
    if (!is_numeric($iznos)) {
        echo "Broj mora biti numericka vrijednost";
        return;
    }

    // Provjera da broj nije manji od 1
    if ($iznos < 1) {
        echo "Broj ne moze biti manji od 1";
        return;
    }

    // Izracun PDV-a
    $pdv = $iznos * $stopa;
    echo "PDV iznosi {$pdv}eur";
}

izracunajPDV(100);


?>
