<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
start_tp_session('PHP_LAB_CHAT');
page_start('Salon de discussion', 'Un salon commun actualisé toutes les trois secondes, sans rechargement complet.', 3);
?><section class="panel chat-shell"><div class="chat-header"><div><h2>Salon général</h2><span class="subtle">Les 50 derniers messages · actualisation automatique</span></div><button id="refresh" class="btn btn-secondary" type="button">Actualiser</button></div>
<div id="history" class="chat-history" role="log" aria-label="Messages du salon"><div class="empty">Chargement des messages…</div></div>
<div class="chat-compose"><form id="chat-form"><div class="field"><label for="pseudo">Votre pseudonyme</label><input id="pseudo" name="pseudo" minlength="2" maxlength="30" placeholder="Ex. Alex" autocomplete="nickname" required></div><div class="compose-row"><textarea class="input" id="contenu" name="contenu" maxlength="1000" placeholder="Écrivez votre message…" aria-label="Votre message" required></textarea><button id="send" class="btn btn-primary" type="submit">Envoyer</button></div><div id="status" class="status-line" role="status" aria-live="polite"></div></form></div></section>
<script>window.CHAT_CSRF = <?= json_encode(csrf_token()) ?>;</script><script src="chat.js" defer></script>
<?php page_end();
