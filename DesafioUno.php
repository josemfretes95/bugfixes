<?php

use function PHPSTORM_META\type;

require_once 'Database.php';

class DesafioUno {


    public static function getClientDebt (string $clientID)
    {
        Database::setDB();

        $lotes = self::getLotes();

        $cobrar['status']            = false;
        $cobrar['message']           = 'No hay Lotes para cobrar';
        $cobrar['data']['total']     = 0;
        $cobrar['data']['detail']    = [];



        foreach($lotes as $lote){


            if(!$lote->vencimiento || $lote->vencimiento < '2022-12-01' || $lote->vencimiento > date('Y-m-d')) continue;

            if($lote->clientID !== $clientID) continue;



            $cobrar['status']             = true;
            $cobrar['message']            = 'Tienes Lotes para cobrar';
            $cobrar['data']['total']     += $lote->precio;
            $cobrar['data']['detail'][]   = (array) $lote;

        }

        echo(json_encode($cobrar));
    }



    private static function getLotes() : array
    {
        $lotes = [];
        $cnx = Database::getConnection();
        $stmt = $cnx->query("SELECT * FROM debts");
        while($rows = $stmt->fetchArray(SQLITE3_ASSOC)){
            $rows['clientID'] = (string) $rows['clientID'];
            $lotes[] = (object) $rows;
        }
        return $lotes;
    }



}

DesafioUno::getClientDebt(123456);