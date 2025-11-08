<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>School Voting System</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet" />

  <!-- Internal CSS -->
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: url('index1.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
    }

    header, main, footer {
      background-color: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(10px);
      padding: 2rem;
      border-radius: 10px;
      text-align: center;
      width: 90%;
      max-width: 500px;
      margin-bottom: 1rem;
    }

    h1, h2 {
      margin-bottom: 1rem;
    }

    .btn {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #45a049;
    }

    footer p {
      font-size: 0.9rem;
    }

    /* Chatbot Styles */
    #chat-toggle {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background-color: #4CAF50;
  color: white;
  border: none;
  padding: 12px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 20px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.2);
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}


    #chatbox {
      position: fixed;
      bottom: 80px;
      right: 20px;
      width: 300px;
      height: 400px;
      background-color: #fff;
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      display: none;
      z-index: 999;
      font-family: 'Poppins', sans-serif;
    }

    #chatbox-header {
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border-radius: 10px 10px 0 0;
      text-align: center;
      font-weight: bold;
    }

    #messages {
      height: calc(100% - 100px);
      overflow-y: auto;
      padding: 5px;
      margin-bottom: 10px;
      color: black;
    }

    .user-msg, .bot-msg {
      margin-bottom: 10px;
    }

    .bot-msg {
      color: blue;
    }

    .user-msg {
      text-align: right;
      color: green;
    }

    #user-input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      font-size: 16px;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <header>
    <h1>School Voting System</h1>
  </header>

  <main>
    <h2>Welcome to the Voting System</h2>
    <a href="pages/login.php" class="btn">Login</a>
  </main>

  <footer>
    <p>&copy; 2025 School Voting System</p>
  </footer>

  <!-- Chat Toggle Button -->
<button id="chat-toggle" onclick="toggleChatbox()">
  <img src="chatbot.png" alt="Chatbot" style="width:40px; height:40px; border-radius: 50%;" />
</button>


  <!-- Chatbot -->
  <div id="chatbox">
    <div id="chatbox-header">Chatbot</div>
    <div id="messages"></div>
    <input type="text" id="user-input" placeholder="Type a message..." onkeydown="checkEnter(event)" />
  </div>

  <script>
    // Toggle chatbox visibility
    function toggleChatbox() {
      const chatbox = document.getElementById('chatbox');
      if (chatbox.style.display === 'none' || chatbox.style.display === '') {
        chatbox.style.display = 'block';
      } else {
        chatbox.style.display = 'none';
      }
    }

    // Add message to chatbox
    function displayMessage(sender, message) {
      const messagesContainer = document.getElementById('messages');
      const msgDiv = document.createElement('div');
      msgDiv.classList.add(sender === 'user' ? 'user-msg' : 'bot-msg');
      msgDiv.textContent = message;
      messagesContainer.appendChild(msgDiv);
      messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Check if Enter is pressed
    function checkEnter(event) {
      if (event.key === 'Enter') {
        let userMessage = document.getElementById('user-input').value.trim();
        if (userMessage) {
          displayMessage('user', userMessage);
          document.getElementById('user-input').value = '';  // Clear input field
          generateBotResponse(userMessage);
        }
      }
    }

    async function generateBotResponse(userMessage) {
  displayMessage('bot', 'Typing...');

  try {
    const response = await fetch("chatbot.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ message: userMessage })
    });

    const data = await response.json();

    // Remove "Typing..."
    const messagesContainer = document.getElementById('messages');
    messagesContainer.lastChild.remove();

    if (data.reply) {
      displayMessage('bot', data.reply);
    } else {
      displayMessage('bot', "Sorry, I didn't receive a valid response.");
    }
  } catch (error) {
    console.error("Fetch error:", error);
    displayMessage('bot', "Sorry, there was a problem connecting to the chatbot.");
  }
}

  </script>

</body>
</html>
