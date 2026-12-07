<h2>Registracija</h2>
<form method="post" action="index.php?page=register">
    <input type="hidden" name="csrf" value="<?= Auth::csrfToken() ?>">
    <label>Vartotojo vardas</label>
    <input name="username" required value="<?= h($_POST['username'] ?? '') ?>">
    <label>Slaptažodis (bent 8 simboliai)</label>
    <input type="password" name="password" required minlength="8">
    <label>Pakartokite slaptažodį</label>
    <input type="password" name="password2" required minlength="8">
    <button type="submit">Registruotis</button>
</form>
