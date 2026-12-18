<?php
require dirname(__DIR__) . '/inc/functions.php';
start_session();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$users = load_json(USERS_FILE);
$needsSetup = empty($users['username']);
$msg = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$err = null;

function flash_redirect(string $text, string $tab): void
{
    $_SESSION['flash'] = $text;
    header('Location: ?tab=' . urlencode($tab));
    exit;
}

function post(string $k): string
{
    return trim((string)($_POST[$k] ?? ''));
}

/* ---------- Eerste keer: account aanmaken ---------- */
if ($needsSetup && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'setup') {
    check_csrf();
    $u = post('username');
    $p = (string)($_POST['password'] ?? '');
    if ($u === '' || strlen($p) < 10) {
        $err = 'Kies een gebruikersnaam en een wachtwoord van minimaal 10 tekens.';
    } elseif ($p !== ($_POST['password2'] ?? '')) {
        $err = 'De wachtwoorden komen niet overeen.';
    } else {
        save_json(USERS_FILE, ['username' => $u, 'hash' => password_hash($p, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user'] = $u;
        $_SESSION['last'] = time();
        flash_redirect('Account aangemaakt. Welkom!', 'prijzen');
    }
}

/* ---------- Inloggen / uitloggen ---------- */
if (!$needsSetup && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    check_csrf();
    if (login_throttled()) {
        $err = 'Te veel mislukte pogingen. Probeer het over 15 minuten opnieuw.';
    } elseif (hash_equals($users['username'], post('username')) && password_verify((string)($_POST['password'] ?? ''), $users['hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $users['username'];
        $_SESSION['last'] = time();
        header('Location: ?tab=prijzen');
        exit;
    } else {
        login_failed();
        $err = 'Onjuiste gebruikersnaam of wachtwoord.';
    }
}

if (($_GET['logout'] ?? '') !== '' && hash_equals(csrf_token(), $_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ./');
    exit;
}

$loggedIn = !$needsSetup && is_logged_in();
$tabs = [
    'prijzen' => 'Prijzen',
    'teksten' => 'Teksten',
    'winkel' => 'Winkel & openingstijden',
    'producten' => 'Productlijst',
    'actie' => 'Actie',
    'contact' => 'Contact',
    'afbeeldingen' => 'Logo & afbeeldingen',
    'account' => 'Wachtwoord',
];
$tab = isset($tabs[$_GET['tab'] ?? '']) ? $_GET['tab'] : 'prijzen';

/* ---------- Opslaan ---------- */
if ($loggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $c = load_json(CONTENT_FILE);
    $action = $_POST['action'] ?? '';
    try {
        switch ($action) {
            case 'prijzen':
                $items = [];
                $namen = $_POST['naam'] ?? [];
                foreach ($namen as $i => $naam) {
                    $naam = trim((string)$naam);
                    if ($naam === '') continue;
                    $p = str_replace(['€', ' '], '', (string)($_POST['prijs'][$i] ?? '0'));
                    if (str_contains($p, ',')) $p = str_replace(['.', ','], ['', '.'], $p);
                    if (!is_numeric($p)) throw new RuntimeException('Ongeldige prijs bij "' . $naam . '".');
                    $items[] = [
                        'naam' => $naam,
                        'prijs' => number_format((float)$p, 2, '.', ''),
                        'eenheid' => trim((string)($_POST['eenheid'][$i] ?? '')),
                    ];
                }
                $c['prijzen']['items'] = $items;
                $c['prijzen']['title'] = post('title');
                $c['prijzen']['note'] = post('note');
                break;
            case 'teksten':
                $c['site']['name'] = post('site_name');
                $c['site']['tagline'] = post('tagline');
                $c['over_ons']['title'] = post('over_title');
                $c['over_ons']['text'] = post('over_text');
                break;
            case 'winkel':
                $c['winkel']['title'] = post('title');
                $c['winkel']['subtitle'] = post('subtitle');
                $c['winkel']['text'] = post('text');
                $uren = [];
                foreach ($_POST['dag'] ?? [] as $i => $dag) {
                    $dag = trim((string)$dag);
                    if ($dag === '') continue;
                    $uren[] = ['dag' => $dag, 'tijd' => trim((string)($_POST['tijd'][$i] ?? ''))];
                }
                $c['winkel']['openingstijden'] = $uren;
                break;
            case 'producten':
                $c['producten']['title'] = post('title');
                $c['producten']['intro'] = post('intro');
                $c['producten']['items'] = array_values(array_filter(array_map('trim', preg_split('/\R/', post('items')))));
                break;
            case 'actie':
                $c['actie']['actief'] = !empty($_POST['actief']);
                $c['actie']['title'] = post('title');
                $c['actie']['text'] = post('text');
                if ($img = handle_upload('actie_image')) $c['actie']['image'] = $img;
                if (!empty($_POST['remove_image'])) $c['actie']['image'] = '';
                break;
            case 'contact':
                foreach (['adres', 'postcode_plaats', 'telefoon', 'email', 'facebook', 'klant_login', 'maps_embed', 'maps_route'] as $k) {
                    $v = post($k);
                    if (in_array($k, ['facebook', 'klant_login', 'maps_embed', 'maps_route'], true) && $v !== '' && !preg_match('#^https://#', $v)) {
                        throw new RuntimeException('Links moeten beginnen met https:// (' . $k . ').');
                    }
                    $c['contact'][$k] = $v;
                }
                if ($c['contact']['email'] !== '' && !filter_var($c['contact']['email'], FILTER_VALIDATE_EMAIL)) {
                    throw new RuntimeException('Ongeldig e-mailadres.');
                }
                break;
            case 'afbeeldingen':
                if ($img = handle_upload('logo')) $c['site']['logo'] = $img;
                if ($img = handle_upload('hero')) $c['site']['hero_image'] = $img;
                if ($img = handle_upload('over_image')) $c['over_ons']['image'] = $img;
                if ($img = handle_upload('winkel_image')) $c['winkel']['image'] = $img;
                break;
            case 'account':
                $u = load_json(USERS_FILE);
                $new = (string)($_POST['new'] ?? '');
                if (!password_verify((string)($_POST['current'] ?? ''), $u['hash'])) throw new RuntimeException('Huidig wachtwoord is onjuist.');
                if (strlen($new) < 10) throw new RuntimeException('Nieuw wachtwoord moet minimaal 10 tekens zijn.');
                if ($new !== ($_POST['new2'] ?? '')) throw new RuntimeException('De nieuwe wachtwoorden komen niet overeen.');
                $u['hash'] = password_hash($new, PASSWORD_DEFAULT);
                if (post('username') !== '') $u['username'] = post('username');
                save_json(USERS_FILE, $u);
                $_SESSION['user'] = $u['username'];
                flash_redirect('Wachtwoord gewijzigd.', 'account');
            default:
                throw new RuntimeException('Onbekende actie.');
        }
        if (!save_json(CONTENT_FILE, $c)) throw new RuntimeException('Opslaan mislukt. Controleer de schrijfrechten van de map data.');
        flash_redirect('Opgeslagen! De wijzigingen staan direct op de website.', $action);
    } catch (RuntimeException $ex) {
        $err = $ex->getMessage();
    }
}

$c = content();
?><!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Beheer | <?= e($c['site']['name']) ?></title>
<link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body>
<?php if (!$loggedIn): ?>
  <main class="login">
    <img src="<?= e(asset($c['site']['logo'])) ?>" alt="" class="login-logo">
    <h1><?= $needsSetup ? 'Beheeraccount aanmaken' : 'Inloggen beheer' ?></h1>
    <?php if ($err): ?><p class="alert error"><?= e($err) ?></p><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $needsSetup ? 'setup' : 'login' ?>">
      <label>Gebruikersnaam <input name="username" autocomplete="username" required autofocus></label>
      <label>Wachtwoord <input type="password" name="password" autocomplete="<?= $needsSetup ? 'new-password' : 'current-password' ?>" required></label>
      <?php if ($needsSetup): ?>
        <label>Herhaal wachtwoord <input type="password" name="password2" autocomplete="new-password" required></label>
        <p class="hint">Dit is de eerste keer dat het beheer wordt geopend. Kies hier de gebruikersnaam en het wachtwoord waarmee u voortaan inlogt (minimaal 10 tekens).</p>
      <?php endif; ?>
      <button class="btn"><?= $needsSetup ? 'Account aanmaken' : 'Inloggen' ?></button>
    </form>
    <p><a href="../">&larr; Terug naar de website</a></p>
  </main>
<?php else: ?>
  <header class="bar">
    <strong>Beheer &middot; <?= e($c['site']['name']) ?></strong>
    <span><a href="../" target="_blank">Bekijk website</a> &middot; <a href="?logout=<?= e(csrf_token()) ?>">Uitloggen</a></span>
  </header>
  <div class="layout">
    <nav class="side">
      <?php foreach ($tabs as $k => $label): ?>
        <a href="?tab=<?= $k ?>" class="<?= $k === $tab ? 'active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <main class="content">
      <?php if ($msg): ?><p class="alert ok"><?= e($msg) ?></p><?php endif; ?>
      <?php if ($err): ?><p class="alert error"><?= e($err) ?></p><?php endif; ?>
      <h1><?= e($tabs[$tab]) ?></h1>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= e($tab) ?>">

      <?php if ($tab === 'prijzen'): ?>
        <label>Kop boven de prijslijst <input name="title" value="<?= e($c['prijzen']['title']) ?>"></label>
        <p class="hint">Pas de prijzen aan en klik op Opslaan. Een prijs mag met komma of punt (9,50). Laat de naam leeg om een product te verwijderen. Gebruik de pijltjes om de volgorde te wijzigen.</p>
        <table class="grid" id="prijzen">
          <thead><tr><th>Product</th><th>Prijs (€)</th><th>Eenheid</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($c['prijzen']['items'] as $p): ?>
            <tr>
              <td><input name="naam[]" value="<?= e($p['naam']) ?>"></td>
              <td><input name="prijs[]" value="<?= e(number_format((float)$p['prijs'], 2, ',', '')) ?>" inputmode="decimal" class="num"></td>
              <td><input name="eenheid[]" value="<?= e($p['eenheid']) ?>" list="eenheden"></td>
              <td class="row-actions"><button type="button" class="up" title="Omhoog">↑</button><button type="button" class="down" title="Omlaag">↓</button><button type="button" class="del" title="Verwijderen">✕</button></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <datalist id="eenheden"><option value="per kg"><option value="per ons"><option value="per stuk"><option value="per doos"><option value="per 500 gram"></datalist>
        <button type="button" class="btn-sec" data-add="prijzen">+ Product toevoegen</button>
        <label>Opmerking onder de prijslijst <input name="note" value="<?= e($c['prijzen']['note']) ?>"></label>

      <?php elseif ($tab === 'teksten'): ?>
        <label>Bedrijfsnaam <input name="site_name" value="<?= e($c['site']['name']) ?>"></label>
        <label>Slogan (grote kop bovenaan) <input name="tagline" value="<?= e($c['site']['tagline']) ?>"></label>
        <label>Kop "Over ons" <input name="over_title" value="<?= e($c['over_ons']['title']) ?>"></label>
        <label>Tekst "Over ons" <textarea name="over_text" rows="8"><?= e($c['over_ons']['text']) ?></textarea></label>
        <p class="hint">Een lege regel tussen twee stukken tekst maakt een nieuwe alinea.</p>

      <?php elseif ($tab === 'winkel'): ?>
        <label>Kop <input name="title" value="<?= e($c['winkel']['title']) ?>"></label>
        <label>Ondertitel <input name="subtitle" value="<?= e($c['winkel']['subtitle']) ?>"></label>
        <label>Tekst <textarea name="text" rows="6"><?= e($c['winkel']['text']) ?></textarea></label>
        <h2>Openingstijden</h2>
        <table class="grid" id="uren">
          <thead><tr><th>Dag</th><th>Tijden</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($c['winkel']['openingstijden'] as $o): ?>
            <tr><td><input name="dag[]" value="<?= e($o['dag']) ?>"></td><td><input name="tijd[]" value="<?= e($o['tijd']) ?>" placeholder="bijv. 08:00 - 18:00"></td>
            <td class="row-actions"><button type="button" class="up">↑</button><button type="button" class="down">↓</button><button type="button" class="del">✕</button></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <button type="button" class="btn-sec" data-add="uren">+ Regel toevoegen</button>

      <?php elseif ($tab === 'producten'): ?>
        <label>Kop <input name="title" value="<?= e($c['producten']['title']) ?>"></label>
        <label>Inleiding <input name="intro" value="<?= e($c['producten']['intro']) ?>"></label>
        <label>Producten (één per regel) <textarea name="items" rows="14"><?= e(implode("\n", $c['producten']['items'])) ?></textarea></label>

      <?php elseif ($tab === 'actie'): ?>
        <label class="check"><input type="checkbox" name="actief" value="1" <?= !empty($c['actie']['actief']) ? 'checked' : '' ?>> Actie tonen op de website</label>
        <label>Titel <input name="title" value="<?= e($c['actie']['title']) ?>"></label>
        <label>Tekst <textarea name="text" rows="6"><?= e($c['actie']['text']) ?></textarea></label>
        <?php if (!empty($c['actie']['image'])): ?>
          <p>Huidige afbeelding:<br><img src="<?= e(asset($c['actie']['image'])) ?>" class="preview" alt=""></p>
          <label class="check"><input type="checkbox" name="remove_image" value="1"> Afbeelding weghalen</label>
        <?php endif; ?>
        <label>Nieuwe afbeelding (optioneel) <input type="file" name="actie_image" accept="image/*"></label>

      <?php elseif ($tab === 'contact'): ?>
        <label>Adres <input name="adres" value="<?= e($c['contact']['adres']) ?>"></label>
        <label>Postcode en plaats <input name="postcode_plaats" value="<?= e($c['contact']['postcode_plaats']) ?>"></label>
        <label>Telefoon <input name="telefoon" value="<?= e($c['contact']['telefoon']) ?>"></label>
        <label>E-mail <input type="email" name="email" value="<?= e($c['contact']['email']) ?>"></label>
        <label>Facebook-pagina <input name="facebook" value="<?= e($c['contact']['facebook']) ?>"></label>
        <label>Link "Inloggen klanten" <input name="klant_login" value="<?= e($c['contact']['klant_login']) ?>"></label>
        <label>Google Maps kaart (embed-link) <input name="maps_embed" value="<?= e($c['contact']['maps_embed']) ?>"></label>
        <label>Google Maps route-link <input name="maps_route" value="<?= e($c['contact']['maps_route']) ?>"></label>

      <?php elseif ($tab === 'afbeeldingen'): ?>
        <p>Huidig logo:<br><img src="<?= e(asset($c['site']['logo'])) ?>" class="preview" alt=""></p>
        <label>Nieuw logo uploaden <input type="file" name="logo" accept="image/*"></label>
        <?php if (!empty($c['site']['hero_image'])): ?><p>Huidige grote foto bovenaan:<br><img src="<?= e(asset($c['site']['hero_image'])) ?>" class="preview" alt=""></p><?php else: ?><p>Er staat nog geen foto bovenaan; er wordt nu een rode achtergrond getoond.</p><?php endif; ?>
        <label>Nieuwe foto uploaden <input type="file" name="hero" accept="image/*"></label>
        <?php foreach (['over_image' => ['over_ons', 'Foto bij "Over ons"'], 'winkel_image' => ['winkel', 'Foto bij "De winkel"']] as $field => [$sec, $label]): ?>
          <?php if (!empty($c[$sec]['image'])): ?><p><?= e($label) ?>:<br><img src="<?= e(asset($c[$sec]['image'])) ?>" class="preview" alt=""></p><?php endif; ?>
          <label>Nieuwe <?= e(lcfirst($label)) ?> <input type="file" name="<?= $field ?>" accept="image/*"></label>
        <?php endforeach; ?>
        <p class="hint">JPG, PNG, WEBP of GIF, maximaal 8 MB.</p>

      <?php elseif ($tab === 'account'): ?>
        <label>Gebruikersnaam <input name="username" value="<?= e($_SESSION['user']) ?>" autocomplete="username"></label>
        <label>Huidig wachtwoord <input type="password" name="current" autocomplete="current-password" required></label>
        <label>Nieuw wachtwoord (min. 10 tekens) <input type="password" name="new" autocomplete="new-password" required></label>
        <label>Herhaal nieuw wachtwoord <input type="password" name="new2" autocomplete="new-password" required></label>
      <?php endif; ?>

        <div class="save"><button class="btn">Opslaan</button></div>
      </form>
    </main>
  </div>
  <script>
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('button');
    if (!b) return;
    var tr = b.closest('tr');
    if (b.classList.contains('del')) { tr.querySelectorAll('input')[0].value = ''; tr.style.display = 'none'; }
    if (b.classList.contains('up') && tr.previousElementSibling) tr.parentNode.insertBefore(tr, tr.previousElementSibling);
    if (b.classList.contains('down') && tr.nextElementSibling) tr.parentNode.insertBefore(tr.nextElementSibling, tr);
    if (b.dataset.add) {
      var body = document.querySelector('#' + b.dataset.add + ' tbody');
      var row = body.querySelector('tr').cloneNode(true);
      row.style.display = '';
      row.querySelectorAll('input').forEach(function (i) { i.value = ''; });
      body.appendChild(row);
      row.querySelector('input').focus();
    }
  });
  </script>
<?php endif; ?>
</body>
</html>
