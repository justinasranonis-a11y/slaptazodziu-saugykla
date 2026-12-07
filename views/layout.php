<!DOCTYPE html>
<html lang="lt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Slaptažodžių saugykla</title>
<style>
* { box-sizing: border-box; }
body { font-family: "Segoe UI", Arial, sans-serif; background: #f2f4f8; margin: 0; color: #222; }
header { background: #2b3a67; color: #fff; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
header a { color: #fff; margin-left: 16px; text-decoration: none; }
main { max-width: 860px; margin: 30px auto; background: #fff; padding: 24px 32px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
label { display: block; margin: 10px 0 4px; font-weight: 600; }
input, select { padding: 8px; width: 100%; border: 1px solid #bbb; border-radius: 4px; font-size: 15px; }
.row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
button { margin-top: 14px; padding: 9px 18px; border: 0; border-radius: 4px; background: #2b3a67; color: #fff; cursor: pointer; font-size: 15px; }
button.secondary { background: #6b7a99; }
button.danger { background: #b33; margin: 0; padding: 5px 10px; }
table { width: 100%; border-collapse: collapse; margin-top: 16px; }
th, td { padding: 8px 10px; border-bottom: 1px solid #e3e3e3; text-align: left; }
th { background: #eef1f7; }
.error { background: #fde8e8; color: #a00; padding: 10px; border-radius: 4px; }
.flash { background: #e6f6ea; color: #156b2c; padding: 10px; border-radius: 4px; }
.pw { font-family: Consolas, monospace; }
.generated { font-family: Consolas, monospace; font-size: 22px; letter-spacing: 1px; }
</style>
</head>
<body>
<header>
    <strong>🔐 Slaptažodžių saugykla</strong>
    <nav>
    <?php if (Auth::check()): ?>
        <span><?= h(Auth::user()['username']) ?></span>
        <a href="index.php?page=dashboard">Mano slaptažodžiai</a>
        <a href="index.php?page=add-password">Naujas</a>
        <a href="index.php?page=change-password">Keisti slaptažodį</a>
        <a href="index.php?page=logout">Atsijungti</a>
    <?php else: ?>
        <a href="index.php?page=login">Prisijungti</a>
        <a href="index.php?page=register">Registruotis</a>
    <?php endif; ?>
    </nav>
</header>
<main>
<?php if ($m = flash()): ?><p class="flash"><?= h($m) ?></p><?php endif; ?>
<?php if (!empty($error)): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<?php require $content; ?>
</main>
</body>
</html>
