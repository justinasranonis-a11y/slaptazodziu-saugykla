<h2>Naujas slaptažodis</h2>
<form method="post" action="index.php?page=add-password">
    <input type="hidden" name="csrf" value="<?= Auth::csrfToken() ?>">

    <fieldset>
        <legend>Generatoriaus parametrai</legend>
        <label>Kiekiai nurodomi</label>
        <select name="mode">
            <option value="units" <?= $params['mode'] === 'units' ? 'selected' : '' ?>>vienetais</option>
            <option value="percent" <?= $params['mode'] === 'percent' ? 'selected' : '' ?>>procentais</option>
        </select>
        <div class="row">
            <div><label>Ilgis</label><input type="number" name="length" min="4" max="128" value="<?= (int)$params['length'] ?>"></div>
            <div><label>Mažosios</label><input type="number" name="lowercase" min="0" value="<?= (int)$params['lowercase'] ?>"></div>
            <div><label>Didžiosios</label><input type="number" name="uppercase" min="0" value="<?= (int)$params['uppercase'] ?>"></div>
            <div><label>Skaičiai</label><input type="number" name="numbers" min="0" value="<?= (int)$params['numbers'] ?>"></div>
            <div><label>Spec. simboliai</label><input type="number" name="specials" min="0" value="<?= (int)$params['specials'] ?>"></div>
        </div>
        <button type="submit" name="action" value="generate" class="secondary" formnovalidate>Generuoti</button>
    </fieldset>

    <label>Svetainės ar programos pavadinimas</label>
    <input name="title" placeholder="pvz. Gmail" value="<?= h($title) ?>">
    <label>Slaptažodis (sugeneruotas arba savo)</label>
    <input name="password" class="generated" value="<?= h($generated) ?>">
    <p><small>Įrašo data ir laikas užpildomi automatiškai.</small></p>
    <button type="submit" name="action" value="save">Išsaugoti</button>
</form>
