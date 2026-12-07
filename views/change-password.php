<h2>Prisijungimo slaptažodžio keitimas</h2>
<p>Pakeitus slaptažodį, Jūsų RAKTAS lieka toks pat, tik peršifruojamas nauju slaptažodžiu, todėl visi išsaugoti slaptažodžiai išlieka pasiekiami.</p>
<form method="post" action="index.php?page=change-password">
    <input type="hidden" name="csrf" value="<?= Auth::csrfToken() ?>">
    <label>Dabartinis slaptažodis</label>
    <input type="password" name="old" required>
    <label>Naujas slaptažodis</label>
    <input type="password" name="new" required minlength="8">
    <label>Pakartokite naują slaptažodį</label>
    <input type="password" name="new2" required minlength="8">
    <button type="submit">Keisti</button>
</form>
