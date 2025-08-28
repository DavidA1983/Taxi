<?php

class TaxiFareCalculator
{

    /**
     * Calcule le prix d'une course de taxi en fonction d'un ensemble de paramètres.
     *
     * @param integer $jourSemaine Le jour de la semaine (0 == dimanche, 1 == lundi... 6 = samedi)
     * @param integer $hour L'heure de la course
     * @param string $zone La zone concernée par la course ("urbaine", "suburbaine", "hors-zone")
     * @param float $distance La distance de la course
     * @param boolean $estFerie true la course s'effectue en jour fériée, false si non.
     * @return float Le prix de la course
     */
    public static function calculateFare(int $jourSemaine, int $hour, string $zone, float $distance, bool $estFerie): float
    {

        // Déclaration de quelques variables utiles
        $priseEnCharge = 2.6;
        $tarifA = 1.06;
        $tarifB = 1.32;
        $tarifC = 1.58;

        //Tarif Hors zone
        if ($zone == "hors-zone") {
            $tarifC = (1.58 * $distance) + 2.6;
            return $tarifC;
        }

        //Tarif Zone suburbaine
        if ($zone == "suburbaine" and $jourSemaine == (1 or 2 or 3 or 4 or 5 or 6) and $hour > 7 and $hour < 19) {
            $tarifB = (1.32 * $distance) + 2.6;
            return $tarifB;
        }

        //Tarif zone suburbaine
        if ($zone == "suburbaine" and $jourSemaine >= 1 and ($hour > 19 or $hour < 7)) {
            $tarifC = (1.58 * $distance) + 2.6;
            return $tarifC;
        }
          if ($zone == "suburbaine" and $jourSemaine == 0 ) {
            $tarifC = (1.58 * $distance) + 2.6;
            return $tarifC;
        }

        // Traiement du cas de la zone urbaine
        if ($zone == "urbaine") {

            //Tarif zone urbaine
            if ($jourSemaine >= 1 and $hour > 10 and $hour < 17 and $estFerie==false) {
                $tarifA = (1.06 * $distance) + 2.6;
                return $tarifA;
            }

            if ($jourSemaine >= 1 and $hour > 17 and $hour < 10) {
                $tarifB = (1.32 * $distance) + 2.6;
                return $tarifB;
            }
            if($jourSemaine == 0 and $hour > 7 and $hour < 24){
                $tarifB = (1.32 * $distance) + 2.6;
                return $tarifB;
            }

            if ($jourSemaine == 0 and $hour <= 7) {
                $tarifC = (1.58 * $distance) + 2.6;
                return $tarifC;
            }

            //Tarif jour férié
            if ($estFerie = true and $jourSemaine >= 1) {
                $tarifB = (1.32 * $distance) + 2.6;
                return $tarifB;
            }
            if ($jourSemaine == 0 and $estFerie = true and $hour <= 7) {
                $tarifC = (1.58 * $distance) + 2.6;
                return $tarifC;
            }
        }


        if ($zone == "suburbaine" and $estFerie == true) {
            $tarifC = (1.58 * $distance) + 2.6;
            return $tarifC;
        }
        return 0.0;
    }
}
