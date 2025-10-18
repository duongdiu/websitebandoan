<?php
// chat_widget.php — giao diện chat hiển thị góc phải website
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chatbot Tiệm Ăn Vặt 🍔</title>
<style>
/* ==== Nút bật chat ==== */
#chat-toggle {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: #ff8a00;
  color: #fff;
  border: none;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  font-size: 28px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  cursor: pointer;
  transition: all 0.3s ease;
  z-index: 9999;
}
#chat-toggle:hover {
  transform: scale(1.1);
  background: #e07000;
}

/* ==== Khung chat ==== */
#chatbot-container {
  position: fixed;
  bottom: 90px;
  right: 20px;
  width: 340px;
  height: 480px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.15);
  font-family: 'Poppins', sans-serif;
  display: none;
  flex-direction: column;
  overflow: hidden;
  z-index: 9998;
  animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

#chat-header {
  background: linear-gradient(135deg, #ff9a3c, #ff6100);
  color: #fff;
  text-align: center;
  padding: 12px;
  font-weight: bold;
  font-size: 16px;
  position: relative;
}

#chat-close {
  position: absolute;
  top: 6px;
  right: 10px;
  background: transparent;
  border: none;
  color: white;
  font-size: 20px;
  cursor: pointer;
}

#chat-body {
  padding: 10px;
  flex: 1;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 8px;
  background: #fafafa;
}

.bot-msg, .user-msg {
  padding: 8px 12px;
  border-radius: 10px;
  max-width: 85%;
  word-wrap: break-word;
  white-space: pre-line;
  font-size: 14px;
  line-height: 1.4em;
}

.bot-msg {
  background: #f1f0f0;
  align-self: flex-start;
}

.user-msg {
  background: #ff8a00;
  color: white;
  align-self: flex-end;
}

#chat-footer {
  display: flex;
  border-top: 1px solid #ddd;
  background: white;
}

#chat-input {
  flex: 1;
  padding: 10px;
  border: none;
  outline: none;
  font-size: 14px;
}

#chat-send {
  background: #ff8a00;
  color: white;
  border: none;
  padding: 0 15px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s;
}

#chat-send:hover {
  background: #e07000;
}
</style>
</head>

<body>

<!-- 🔘 Nút bật chat -->
<button id="chat-toggle">💬</button>

<!-- 💬 Khung chat -->
<div id="chatbot-container">
  <div id="chat-header">
    Trợ lý DgDiuFood 🍔
    <button id="chat-close">&times;</button>
  </div>
  <div id="chat-body">
    <div class="bot-msg">Xin chào 👋, tôi có thể giúp gì cho bạn?<br>👉 Ví dụ: "Xem menu", "Khuyến mãi hôm nay", "Món ít béo"</div>
  </div>
  <div id="chat-footer">
    <input type="text" id="chat-input" placeholder="Nhập tin nhắn..." autocomplete="off">
    <button id="chat-send">Gửi</button>
  </div>
</div>

<script>
const chatToggle = document.getElementById("chat-toggle");
const chatBox = document.getElementById("chatbot-container");
const chatClose = document.getElementById("chat-close");
const chatBody = document.getElementById("chat-body");
const chatInput = document.getElementById("chat-input");
const chatSend = document.getElementById("chat-send");

// Hiện / Ẩn chat
chatToggle.addEventListener("click", () => {
  chatBox.style.display = "flex";
  chatToggle.style.display = "none";
});

chatClose.addEventListener("click", () => {
  chatBox.style.display = "none";
  chatToggle.style.display = "block";
});

// Thêm tin nhắn vào khung chat
function appendMessage(text, sender) {
  const div = document.createElement("div");
  div.className = sender === "bot" ? "bot-msg" : "user-msg";
 div.innerHTML = text.replace(/\n/g, "<br>");

  chatBody.appendChild(div);
  chatBody.scrollTop = chatBody.scrollHeight;
}

// Gửi tin nhắn
chatSend.onclick = sendMessage;
chatInput.addEventListener("keypress", e => {
  if (e.key === "Enter") sendMessage();
});

async function sendMessage() {
  const msg = chatInput.value.trim();
  if (!msg) return;
  appendMessage(msg, "user");
  chatInput.value = "";

  try {
    const res = await fetch("https://dgdiu.food/food_order/chatbot.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({ message: msg })
    });

    const reply = await res.text();
    appendMessage(reply, "bot");
  } catch (err) {
    appendMessage("🚫 Không thể kết nối tới máy chủ.", "bot");
    console.error(err);
  }
}
</script>
</body>
</html>
