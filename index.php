<?php include 'header.php'; ?>
<body>
<div class="chat-wrapper">
  <div class="chat-header d-flex justify-content-between align-items-center px-3">
    <span>🤖 Asisten Pembaca PDF & AI</span>
    
  </div>

  <div class="pdf-upload">
    <form id="uploadForm" enctype="multipart/form-data" class="w-100 d-flex gap-2">
      <input type="file" id="pdfFile" class="form-control" name="pdf" accept="application/pdf" required>
      <button class="btn btn-light" type="submit" id="uploadBtn">
        <i class="bi bi-upload"></i> Upload
      </button>
    </form>
  </div>

  <div class="chat-body" id="chatBody">
    <div class="message ai">  👋 Halo! Silakan <b>unggah file PDF</b> kalau mau aku bantu meringkas isinya, atau langsung <b>ketik pertanyaanmu</b> di bawah untuk mulai ngobrol.</div>
  </div>

  <div class="input-area">
    <input type="text" id="userInput" placeholder="Ketik pesan atau pertanyaan..." autocomplete="off">
    <button id="sendBtn" title="Kirim"><i class="bi bi-send-fill"></i></button>
  </div>
</div>

<script src="chat.js"></script>
</body>
</html>
