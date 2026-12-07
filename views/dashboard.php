<h2>Mano slaptažodžiai</h2>
<a href="index.php?page=add-password"><button type="button">+ Naujas slaptažodis</button></a>
<?php if (!$entries): ?>
    <p>Kol kas nėra išsaugotų slaptažodžių.</p>
<?php else: ?>
<table>
    <tr><th>Pavadinimas</th><th>Slaptažodis</th><th>Įrašyta</th><th></th></tr>
    <?php foreach ($entries as $e): ?>
    <tr>
        <td><?= h($e['title']) ?></td>
        <td>
            <span class="pw" data-pw="<?= h($e['password']) ?>">••••••••</span>
            <button type="button" class="secondary" style="margin:0;padding:3px 8px" onclick="toggle(this)">Rodyti</button>
            <button type="button" class="secondary" style="margin:0;padding:3px 8px" onclick="navigator.clipboard.writeText(this.parentNode.querySelector('.pw').dataset.pw)">Kopijuoti</button>
        </td>
        <td><?= h($e['created_at']) ?></td>
        <td>
            <form method="post" action="index.php?page=dashboard" onsubmit="return confirm('Ištrinti įrašą?')">
                <input type="hidden" name="csrf" value="<?= Auth::csrfToken() ?>">
                <button class="danger" name="delete" value="<?= (int)$e['id'] ?>">Trinti</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<script>
function toggle(btn) {
    const s = btn.parentNode.querySelector('.pw');
    const shown = s.textContent === s.dataset.pw;
    s.textContent = shown ? '••••••••' : s.dataset.pw;
    btn.textContent = shown ? 'Rodyti' : 'Slėpti';
}
</script>
