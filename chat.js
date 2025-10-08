const chatBody = document.getElementById('chatBody');
const input = document.getElementById('userInput');
const sendBtn = document.getElementById('sendBtn');
const uploadForm = document.getElementById('uploadForm');
const uploadBtn = document.getElementById('uploadBtn');
const resetChat = document.getElementById('resetChat');

function appendMessage(sender, text) {
  const div = document.createElement('div');
  div.classList.add('message', sender);
  div.innerHTML = cleanGeminiFormat(text);
  chatBody.appendChild(div);
  chatBody.scrollTop = chatBody.scrollHeight;
}

function cleanGeminiFormat(text) {
  return text
    .replace(/\*\*(.*?)\*\*/g, '$1')
    .replace(/\*(.*?)\*/g, '$1')
    .replace(/^\s*[\-\*]\s+/gm, '<li>')
    .replace(/(<li>.*?)(?=\n|$)/g, '$1</li>')
    .replace(/(<li>.*<\/li>)+/g, '<ul>$&</ul>')
    .replace(/\n{2,}/g, '<br><br>')
    .replace(/\n/g, '<br>');
}

async function sendMessage() {
  const message = input.value.trim();
  if (!message) return;
  appendMessage('user', message);
  input.value = '';

  appendMessage('ai', '⏳ Sedang berpikir...');
  const loading = chatBody.querySelector('.ai:last-child');

  try {
    const res = await fetch('chat.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message })
    });
    const data = await res.json();
    loading.remove();
    appendMessage('ai', data.reply);
  } catch {
    loading.remove();
    appendMessage('ai', '⚠️ Gagal koneksi ke server.');
  }
}

sendBtn.addEventListener('click', sendMessage);
input.addEventListener('keydown', e => e.key === 'Enter' && sendMessage());

// === Upload PDF ===
uploadForm.addEventListener('submit', async e => {
  e.preventDefault();
  const file = document.getElementById('pdfFile').files[0];
  if (!file) return alert("Pilih file PDF dulu!");

  appendMessage('ai', `📄 Sedang membaca <b>${file.name}</b>... <span class="spinner"></span>`);
  const loading = chatBody.querySelector('.ai:last-child');
  uploadBtn.disabled = true;
  uploadBtn.innerHTML = `<i class="bi bi-hourglass-split"></i> Memproses...`;

  const formData = new FormData();
  formData.append('pdf', file);

  try {
    const res = await fetch('chat.php', { method: 'POST', body: formData });
    const data = await res.json();
    loading.remove();
    appendMessage('ai', data.reply);
  } catch {
    loading.innerHTML = '⚠️ Gagal membaca PDF.';
  } finally {
    uploadBtn.disabled = false;
    uploadBtn.innerHTML = `<i class="bi bi-upload"></i> Upload`;
  }
});

// === Reset chat ===
resetChat.addEventListener('click', async () => {
  await fetch('chat.php', { method: 'POST', body: new URLSearchParams({ reset: true }) });
  chatBody.innerHTML = `<div class="message ai">👋 Chat telah direset. Unggah PDF atau mulai percakapan baru.</div>`;
});
