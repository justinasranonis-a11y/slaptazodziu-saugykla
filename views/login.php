<h2>Prisijungimas</h2>
<form method="post" action="index.php?page=login">
    <input type="hidden" name="csrf" value="<?= Auth::csrfToken() ?>">
    <label>Vartotojo vardas</label>
    <input name="username" required autofocus>
    <label>Slaptažodis</label>
    <input type="password" name="password" required>
    <button type="submit">Prisijungti</button>
</form>
<p>Neturite paskyros? <a href="index.php?page=register">Registruokitės</a></p>
