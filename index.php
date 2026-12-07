<?php
// Vienintelis įėjimo taškas (front controller): index.php?page=...

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/PasswordVault.php';
require_once __DIR__ . '/classes/PasswordGenerator.php';

Auth::start();

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect(string $page): never { header("Location: index.php?page=$page"); exit; }
function flash(?string $msg = null): ?string
{
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}
function view(string $name, array $data = []): void
{
    extract($data);
    $content = __DIR__ . "/views/$name.php";
    require __DIR__ . '/views/layout.php';
}

$page = $_GET['page'] ?? (Auth::check() ? 'dashboard' : 'login');
$public = ['login', 'register'];
if (!in_array($page, $public, true) && !Auth::check()) {
    redirect('login');
}

$error = null;
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Auth::verifyCsrf();
    }
    $users = new User();

    switch ($page) {
        case 'register':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (($_POST['password'] ?? '') !== ($_POST['password2'] ?? '')) {
                    throw new InvalidArgumentException('Slaptažodžiai nesutampa.');
                }
                $users->register($_POST['username'] ?? '', $_POST['password'] ?? '');
                flash('Registracija sėkminga. Prisijunkite.');
                redirect('login');
            }
            view('register');
            break;

        case 'login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $u = $users->login($_POST['username'] ?? '', $_POST['password'] ?? '');
                if ($u) {
                    Auth::login($u);
                    redirect('dashboard');
                }
                throw new InvalidArgumentException('Neteisingas vartotojo vardas arba slaptažodis.');
            }
            view('login');
            break;

        case 'logout':
            Auth::logout();
            Auth::start();
            flash('Atsijungėte.');
            redirect('login');

        case 'dashboard':
            $u = Auth::user();
            $vault = new PasswordVault($u['id'], $u['key']);
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
                $vault->delete((int)$_POST['delete']);
                flash('Įrašas ištrintas.');
                redirect('dashboard');
            }
            view('dashboard', ['entries' => $vault->all()]);
            break;

        case 'add-password':
            $u = Auth::user();
            $params = [
                'length' => (int)($_POST['length'] ?? 12),
                'lowercase' => (int)($_POST['lowercase'] ?? 4),
                'uppercase' => (int)($_POST['uppercase'] ?? 3),
                'numbers' => (int)($_POST['numbers'] ?? 3),
                'specials' => (int)($_POST['specials'] ?? 2),
                'mode' => ($_POST['mode'] ?? 'units') === 'percent' ? 'percent' : 'units',
            ];
            $generated = $_POST['password'] ?? '';
            $title = $_POST['title'] ?? '';
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (($_POST['action'] ?? '') === 'generate') {
                    $gen = new PasswordGenerator(...array_values($params));
                    $generated = $gen->generate();
                } else {
                    (new PasswordVault($u['id'], $u['key']))->add($title, $generated);
                    flash('Slaptažodis išsaugotas.');
                    redirect('dashboard');
                }
            }
            view('add-password', compact('params', 'generated', 'title'));
            break;

        case 'change-password':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (($_POST['new'] ?? '') !== ($_POST['new2'] ?? '')) {
                    throw new InvalidArgumentException('Nauji slaptažodžiai nesutampa.');
                }
                $users->changePassword(Auth::user()['id'], $_POST['old'] ?? '', $_POST['new'] ?? '');
                flash('Slaptažodis pakeistas, RAKTAS peršifruotas.');
                redirect('dashboard');
            }
            view('change-password');
            break;

        default:
            http_response_code(404);
            echo 'Puslapis nerastas';
    }
} catch (InvalidArgumentException | RuntimeException $e) {
    $error = $e->getMessage();
    // Grąžinamas tas pats puslapis su klaida ir įvestomis reikšmėmis
    $data = ['error' => $error];
    if ($page === 'add-password') $data += compact('params', 'generated', 'title');
    if ($page === 'dashboard') $page = 'login';
    view(in_array($page, ['register', 'login', 'add-password', 'change-password']) ? $page : 'login', $data);
} catch (PDOException $e) {
    http_response_code(500);
    view('login', ['error' => 'Duomenų bazės klaida: ' . $e->getMessage()]);
}
