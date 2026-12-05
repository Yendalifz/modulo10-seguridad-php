<?php
session_start();

# Cuando no se invoca por POST, regresalo al login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

# Recibe los datos y valida
$email_recibido = filter_input(INPUT_POST, 'usr_email', FILTER_VALIDATE_EMAIL);
$email_previo = (string) filter_input(INPUT_POST, 'usr_email');
$password_recibido = $_POST['usr_password'] ?? '';

if (!$email_recibido || !is_string($password_recibido) || $password_recibido === '') {
    $_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $email_previo;
    header('Location: login-form.php');
    exit;    
}

# Validar las credenciales contra la base de datos
# Primero la consulta de la cuenta por el email
# Segundo, verificar la contraseña con password_verify()

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=modulo10';
$config = parse_ini_file(__DIR__ . '/../../.env');

$pdo = new PDO($dsn, $config['POSTGRES_USER'], $config['POSTGRES_PASSWORD'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

# 1: Consulta preparada para buscar SOLAMENTE POR EL LOGIN:
$stmt = $pdo->prepare(
    'SELECT id_usuario, email, passwd FROM usuario WHERE email = :email LIMIT 1'
);
$stmt->execute(['email' => $email_recibido]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

# Verificar las credenciales
# 1) Que la consulta haya devuelto datos
# 2) Que la contraseña coincida, con password_verify()
if ($registro_usuario && password_verify($password_recibido, $registro_usuario['passwd'])) {
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];
    $_SESSION['ultima_actividad'] = time();
    header('Location:./dashboard.php');
    exit;
} 

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $email_previo;
header('Location: login-form.php');
exit;    

?>

