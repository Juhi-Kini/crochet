function sendMessage() {
    const username = document.getElementById("username").value;
    const message = document.getElementById("message").value;
  
    if (username.trim() === "" || message.trim() === "") return;
  
    fetch("send_message.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `username=${encodeURIComponent(username)}&message=${encodeURIComponent(message)}`
    }).then(() => {
      document.getElementById("message").value = "";
      loadMessages(); // Refresh messages
    });
  }
  
  function loadMessages() {
    fetch("get_message.php")
      .then(res => res.json())
      .then(data => {
        const chatBox = document.getElementById("chat-box");
        chatBox.innerHTML = "";
        data.forEach(msg => {
          chatBox.innerHTML += `<p><strong>${msg.username}:</strong> ${msg.message}</p>`;
        });
        chatBox.scrollTop = chatBox.scrollHeight;
      });
  }
  
  setInterval(loadMessages, 2000); // Refresh every 2 seconds
  window.onload = loadMessages;
  