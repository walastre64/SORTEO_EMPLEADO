<?php
header("Content-Type: application/json; charset=UTF-8");
include("../conexion/conexionsqlsrv.php");
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
session_start();

// Verifico que el usuario exista con esa cédula
$qry = "SELECT TOP 1 nombre, cedula,crh_nom gerencia  FROM [dbo].[vrh_genpersonalActivo] ORDER BY NEWID(),fecing desc";
$rst = sqlsrv_query($conn, $qry, array(), array("Scrollable" => "buffered"));

if ($rst === false) {
    die(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($rst, SQLSRV_FETCH_ASSOC);
echo json_encode($row);

sqlsrv_free_stmt($rst);
sqlsrv_close($conn);
?>
