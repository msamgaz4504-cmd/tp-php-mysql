const historyBox = document.getElementById('history');
const form = document.getElementById('chat-form');
const pseudo = document.getElementById('pseudo');
const content = document.getElementById('contenu');
const statusBox = document.getElementById('status');
const send = document.getElementById('send');
let refreshing = false;
pseudo.value = sessionStorage.getItem('phpLabPseudo') || '';
pseudo.addEventListener('input', () => sessionStorage.setItem('phpLabPseudo', pseudo.value));

function makeMessage(item) {
  const article = document.createElement('article');
  article.className = 'message' + (item.pseudo === pseudo.value.trim() ? ' mine' : '');
  const meta = document.createElement('div');
  meta.className = 'message-meta';
  meta.textContent = `${item.pseudo} · ${item.heure}`;
  const body = document.createElement('div');
  body.className = 'message-body';
  body.textContent = item.contenu;
  article.append(meta, body);
  return article;
}

async function refresh(forceBottom = false) {
  if (refreshing) return;
  refreshing = true;
  document.getElementById('refresh').disabled = true;
  const nearBottom = historyBox.scrollHeight - historyBox.scrollTop - historyBox.clientHeight < 55;
  const oldTop = historyBox.scrollTop;
  try {
    const response = await fetch('api.php', { cache: 'no-store' });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Actualisation impossible.');
    const nodes = data.messages.length ? data.messages.map(makeMessage) : [];
    if (nodes.length) historyBox.replaceChildren(...nodes);
    else { const empty = document.createElement('div'); empty.className = 'empty'; empty.textContent = 'Aucun message. Commencez la discussion.'; historyBox.replaceChildren(empty); }
    if (forceBottom || nearBottom) historyBox.scrollTop = historyBox.scrollHeight;
    else historyBox.scrollTop = oldTop;
    statusBox.textContent = `À jour · ${new Date().toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'})}`;
    statusBox.style.color = '';
  } catch (error) { statusBox.textContent = `Échec réseau : ${error.message}`; statusBox.style.color = 'var(--danger)'; }
  finally { refreshing = false; document.getElementById('refresh').disabled = false; }
}

form.addEventListener('submit', async event => {
  event.preventDefault();
  if (send.disabled) return;
  send.disabled = true;
  statusBox.textContent = 'Envoi en cours…';
  try {
    const response = await fetch('api.php', {method:'POST', body:new FormData(form), headers:{'X-CSRF-Token':window.CHAT_CSRF}});
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Envoi impossible.');
    content.value = '';
    statusBox.textContent = 'Message envoyé.';
    await refresh(true);
  } catch (error) { statusBox.textContent = error.message; statusBox.style.color = 'var(--danger)'; }
  finally { send.disabled = false; content.focus(); }
});
document.getElementById('refresh').addEventListener('click', () => refresh());
refresh(true);
setInterval(() => refresh(), 3000);
