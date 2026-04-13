<?php
$tipo = $_POST["modulo"]; // 1 es caja 2 es ejecutivo
$fechaHoy = date('Y-m-d');
$siguiente = 0;
 require("vendor/autoload.php");
 $results = DB::queryFirstRow("SELECT * FROM contador WHERE fecha=%s AND fk_tipo_area=%s", $fechaHoy, $tipo);
 if($results){
   $siguiente = (int) $results['consecutivo'] + 1;
      DB::update('contador', [
         'consecutivo' => $siguiente],
         'id=%i', $results['id']
         );

 }else{
    $siguiente = 1;
    DB::insert('contador', [
    'consecutivo' => $siguiente,
    'fecha' => $fechaHoy,
    'fk_tipo_area'=> $tipo,
    ]);
   }
   if($tipo == 1){
      $folioSiguiente = "C-".str_pad($siguiente, 3, "0", STR_PAD_LEFT);       
        }else if($tipo==2){
      $folioSiguiente = "E-".str_pad($siguiente, 3, "0", STR_PAD_LEFT);
   }
        echo $folioSiguiente;
?>