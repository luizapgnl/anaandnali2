<?php
$host = "localhost";
$dbname = "sensor";
$username = "root";
$password = ""; 
try {    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['velocidade'])) {
            $velocidade = filter_var($_POST['velocidade'], FILTER_VALIDATE_FLOAT);
            if ($velocidade !== false) {

                $sql = "INSERT INTO velocidade (velocidade) VALUES (:velocidade)";
                $stmt = $pdo->prepare($sql);                
                $stmt->bindParam(':velocidade', $velocidade);
                $stmt->execute();

                http_response_code(200);
                echo ">>> [DB] Salvo com sucesso: " . $velocidade . " km/h";       
            } 
            else {
                http_response_code(400);
                echo "Erro: O valor de velocidade está errado!";
            }
        } 
        else {
            http_response_code(400);
            echo "Erro: Parâmetro 'velocidade' não foi enviado.";
        }
     }
        else {
        http_response_code(405);
        echo "Erro: Método não permitido. Utilize POST.";
    }

}

catch (PDOException $e) {
    http_response_code(500);
    echo "Erro ao inserir no MySQL: " . $e->getMessage();
}
?>