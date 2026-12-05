<?php
session_start();
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function euros($n) { return number_format((float)$n, 2, ',', ' ') . ' €'; }
try {
    $db = new PDO(getenv('SHOP_DSN') ?: 'mysql:host=localhost;dbname=boutique_demo;charset=utf8mb4', getenv('SHOP_USER') ?: 'root', getenv('SHOP_PASSWORD') ?: '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (PDOException $e) { http_response_code(500); exit('Base indisponible. Importez schema.sql et démarrez MySQL.'); }
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['cart'] ??= [];
$produits = $db->query('SELECT * FROM produits ORDER BY id')->fetchAll(PDO::FETCH_UNIQUE);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Requête invalide.'); }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $msg = '';
    if ($action === 'add' && isset($produits[$id])) $msg = 'Produit ajouté au panier.';
    if ($action === 'add' && isset($produits[$id])) $_SESSION['cart'][$id] = min(99, ($_SESSION['cart'][$id] ?? 0)+1);
    if ($action === 'remove') unset($_SESSION['cart'][$id]);
    if ($action === 'minus' && isset($_SESSION['cart'][$id])) { if (--$_SESSION['cart'][$id] <= 0) unset($_SESSION['cart'][$id]); }
    if ($action === 'logout') { unset($_SESSION['email']); session_regenerate_id(true); }
    if (in_array($action, ['register','login'], true)) {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>150 || strlen($password)<8 || strlen($password)>72) $msg='Email valide et mot de passe de 8 à 72 octets requis.';
        elseif ($action === 'register') {
            try { $db->prepare('INSERT INTO utilisateurs(email,password_hash) VALUES (?,?)')->execute([$email,password_hash($password,PASSWORD_DEFAULT)]); $msg='Compte créé. Connectez-vous.'; }
            catch(PDOException $e) { $msg='Inscription impossible (email peut-être déjà utilisé).'; }
        } else {
            $q=$db->prepare('SELECT password_hash FROM utilisateurs WHERE email=?'); $q->execute([$email]); $row=$q->fetch();
            if ($row && password_verify($password,$row['password_hash'])) { session_regenerate_id(true); $_SESSION['email']=$email; $msg='Connexion réussie.'; }
            else $msg='Identifiants incorrects.';
        }
    }
    $_SESSION['msg']=$msg; $anchor = in_array($action,['add','remove','minus'],true) ? 'panier' : 'compte'; header('Location: index.php#'.$anchor); exit;
}
$msg=$_SESSION['msg'] ?? ''; unset($_SESSION['msg']);
function token() { return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
?>
<?php $count=array_sum($_SESSION['cart']); $total=0; foreach($_SESSION['cart'] as $id=>$qty) if(isset($produits[$id])) $total+=(float)$produits[$id]['prix']*$qty; ?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>TechShop Studio | Accessoires tech</title><link rel="stylesheet" href="style.css"><script defer src="app.js"></script></head>
<body>
<div class="topline">TECHSHOP STUDIO <span>·</span> Projet BTS DAI <span>·</span> Boutique de démonstration</div>
<header class="nav"><a class="brand" href="#"><span class="logo">T</span> techshop<span class="dot">.</span></a><nav><a href="#catalogue">Catalogue</a><a href="#compte">Mon compte</a><a class="cart-link" href="#panier">Panier <span><?=h($count)?></span></a></nav></header>
<main>
<section class="hero"><div class="hero-copy"><div class="eyebrow"><span></span> COLLECTION ESSENTIELS / 01</div><h1>Upgrade ton<br> espace<span class="mint">.</span></h1><p>Des accessoires pensés pour travailler, créer et jouer. Découvre les essentiels de ton setup.</p><a class="primary" href="#catalogue">Explorer la collection <span>↗</span></a><small>4 essentiels sélectionnés · Sans paiement réel</small></div><div class="hero-art"><img src="assets/hero.svg" alt="Illustration d’un espace de travail avec écran, clavier et casque"></div></section>
<div class="benefits"><span><b>01</b> Accessoires du quotidien</span><span><b>02</b> Panier interactif</span><span><b>03</b> Compte utilisateur</span></div>
<?php if($msg): ?><p role="status" class="notice"><?=h($msg)?></p><?php endif; ?>
<section id="catalogue" class="section"><div class="section-head"><div><div class="kicker">LA COLLECTION</div><h2>Les indispensables.</h2><p>Des accessoires utiles, au design soigné.</p></div><label class="search"><span>⌕</span><input id="search" type="search" placeholder="Rechercher un produit…" aria-label="Rechercher un produit"></label></div>
<div class="grid">
<?php $cats=[1=>'BUREAU',2=>'BUREAU',3=>'AUDIO',4=>'ERGONOMIE']; foreach($produits as $id=>$p): ?>
<article class="product" data-name="<?=h($p['nom'].' '.$p['description'].' '.($cats[$id]??'TECH'))?>"><div class="product-image"><img src="assets/<?=in_array((int)$id,[1,2,3,4],true)?(int)$id:'hero'?>.svg" alt="Illustration : <?=h($p['nom'])?>"><span><?=h($cats[$id]??'TECH')?></span></div><div class="product-info"><h3><?=h($p['nom'])?></h3><p><?=h($p['description'])?></p><div class="price"><?=euros($p['prix'])?></div><form method="post"><?=token()?><input type="hidden" name="id" value="<?=h($id)?>"><button class="add" name="action" value="add">Ajouter au panier <span>+</span></button></form></div></article><?php endforeach; ?>
</div><p id="empty-search" hidden>Aucun produit ne correspond à cette recherche.</p></section>
<div class="lower"><section id="panier" class="panel"><div class="kicker">VOTRE SÉLECTION</div><h2>Mon panier <span class="pill"><?=h($count)?></span></h2>
<?php if(!$count): ?><p class="muted">Votre panier est vide. Découvrez notre collection !</p><?php endif; ?>
<?php foreach($_SESSION['cart'] as $id=>$qty): if(!isset($produits[$id])) continue; $p=$produits[$id]; ?><div class="line"><div><b><?=h($p['nom'])?></b><small><?=euros($p['prix']*$qty)?></small></div><form method="post"><?=token()?><input type="hidden" name="id" value="<?=h($id)?>"><button class="qty" name="action" value="minus" aria-label="Diminuer">−</button><span><?=h($qty)?></span><button class="qty" name="action" value="add" aria-label="Augmenter">+</button><button class="remove" name="action" value="remove">Retirer</button></form></div><?php endforeach; ?>
<div class="total"><span>Total</span><strong><?=euros($total)?></strong></div><p class="muted">Démonstration pédagogique : aucun achat ni paiement réel.</p></section>
<section id="compte" class="panel"><div class="kicker">ESPACE CLIENT</div><h2>Mon compte.</h2><?php if(isset($_SESSION['email'])): ?><p>Connecté : <?=h($_SESSION['email'])?></p><form method="post"><?=token()?><button class="primary" name="action" value="logout">Déconnexion</button></form><?php else: ?><p class="muted">Créez un compte de test ou connectez-vous.</p><form method="post" class="account"><?=token()?><label>Email<input type="email" name="email" required maxlength="150" placeholder="demo@example.com"></label><label>Mot de passe<input type="password" name="password" required minlength="8" maxlength="72" placeholder="8 caractères minimum"></label><div class="actions"><button class="primary" name="action" value="login">Connexion</button><button class="outline" name="action" value="register">Créer un compte</button></div></form><?php endif; ?></section></div>
</main><footer><a class="brand" href="#">techshop<span class="dot">.</span></a><span>Projet pédagogique BTS DAI · PHP / MySQL / JavaScript</span><span>Illustrations originales · Démo locale</span></footer></body></html>
