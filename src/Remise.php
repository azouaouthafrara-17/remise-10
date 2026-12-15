<?php

class Remise
{
    public function calcul(float $montant): float
    {
        return $montant * 0.10;
    }
}