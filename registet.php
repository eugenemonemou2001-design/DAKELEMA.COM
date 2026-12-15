<?php

$host = "localhost";
$dbname = "dakelema";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    http_response_code(500);
    exit("Erreur de connexion à la base de données.");
}



3. PHP — Inscription des utilisateurs
Fichier : api/register.php

<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Méthode non autorisée"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data["name"] ?? "");
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8
) {
    http_response_code(400);
    echo json_encode(["message" => "Informations incorrectes"]);
    exit;
}

try {

    $sql = "INSERT INTO users (name, email, password)
            VALUES (:name, :email, :password)";

    $stmt = $pdo->prepare($sql);

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":password" => $hash
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Inscription réussie sur DAKELEMA.COM"
    ]);

} catch (PDOException $e) {

    if ($e->getCode() === "23000") {
        http_response_code(409);
        echo json_encode([
            "message" => "Cette adresse e-mail existe déjà"
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "message" => "Erreur lors de l'inscription"
        ]);
    }
}