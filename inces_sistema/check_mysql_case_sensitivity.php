<?php
// check_mysql_case_sensitivity.php
// Script para verificar la variable lower_case_table_names en MySQL

require_once __DIR__ . '/models/Database.php';

try {
    $conn = Database::getInstance()->getConnection();
    $stmt = $conn->query("SHOW VARIABLES LIKE 'lower_case_table_names'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo "Variable: " . $result['Variable_name'] . "\n";
        echo "Valor: " . $result['Value'] . "\n";

        switch ($result['Value']) {
            case '0':
                echo "MySQL es case-sensitive con nombres de tablas (Linux típico).\n";
                break;
            case '1':
                echo "MySQL no es case-sensitive con nombres de tablas (Windows típico).\n";
                break;
            case '2':
                echo "MySQL es case-insensitive pero guarda nombres en mayúsculas.\n";
                break;
            default:
                echo "Valor desconocido para lower_case_table_names.\n";
        }
    } else {
        echo "No se pudo obtener la variable lower_case_table_names.\n";
    }
} catch (PDOException $e) {
    echo "Error al conectar o consultar la base de datos: " . $e->getMessage() . "\n";
}
?>
