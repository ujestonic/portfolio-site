<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

function find_user_by_email(string $email): ?array
{
    $conn = get_db_connection();
    $stmt = $conn->prepare('SELECT id, ad_soyad, email, parola, rol, personel_onay_durumu FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user ?: null;
}

function login_user(string $email, string $password): bool
{
    $user = find_user_by_email($email);
    if ($user && password_verify($password, $user['parola'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'ad_soyad' => $user['ad_soyad'],
            'email' => $user['email'],
            'rol' => $user['rol'],
            'personel_onay_durumu' => $user['personel_onay_durumu']
        ];
        return true;
    }
    return false;
}

function register_user(string $name, string $email, string $password, string $role, ?string $phone = null): bool
{
    $conn = get_db_connection();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $personel_status = $role === 'personel' ? 'bekliyor' : 'onayli';
    $stmt = $conn->prepare('INSERT INTO users (ad_soyad, email, parola, rol, telefon, personel_onay_durumu) VALUES (?,?,?,?,?,?)');
    $stmt->bind_param('ssssss', $name, $email, $hash, $role, $phone, $personel_status);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function logout_user(): void
{
    session_destroy();
}
