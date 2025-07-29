<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Interface</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-2xl bg-white rounded-lg shadow-lg flex flex-col h-[80vh]">
        <!-- Chat Header -->
        <div class="bg-blue-600 text-white p-4 rounded-t-lg">
            <h1 class="text-lg font-semibold">AI Chat</h1>
        </div>

        <!-- Chat Messages -->
        <div id="chat-box" class="flex-1 p-4 overflow-y-auto">
            <div class="space-y-4">
                <!-- Messages will be appended here -->
            </div>
        </div>

        <!-- Chat Input -->
        <div class="p-4 border-t border-gray-200">
            <div class="flex flex-col space-y-2">
                <input type="text" id="message-input" class="flex-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Type your message...">
                <input type="text" id="image-input" class="flex-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter image URL (optional)...">
                <button id="send-button" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Send</button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('send-button').addEventListener('click', sendMessage);
        document.getElementById('message-input').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') sendMessage();
        });
        document.getElementById('image-input').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') sendMessage();
        });

        async function sendMessage() {
            const messageInput = document.getElementById('message-input');
            const imageInput = document.getElementById('image-input');
            const message = messageInput.value.trim();
            const image_url = imageInput.value.trim();

            if (!message && !image_url) return;

            let displayMessage = message;
            if (image_url) {
                displayMessage += `<br><img src="${image_url}" alt="User Image" class="max-w-xs mt-2 rounded-lg">`;
            }
            appendMessage('You', displayMessage, 'bg-blue-100 text-right ml-auto');
            messageInput.value = '';
            imageInput.value = '';

            try {
                const response = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ message, image_url }),
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();
                const reply = data.reply || 'No response from AI';

                appendMessage('AI', reply, reply.startsWith('Error') ? 'bg-red-200 text-left mr-auto' : 'bg-gray-200 text-left mr-auto');
            } catch (error) {
                console.error('Error:', error);
                appendMessage('AI', `Error: ${error.message}`, 'bg-red-200 text-left mr-auto');
            }
        }

        function appendMessage(sender, text, style) {
            const chatBox = document.getElementById('chat-box').querySelector('div');
            const messageDiv = document.createElement('div');
            messageDiv.className = `p-3 rounded-lg ${style} max-w-xs md:max-w-md`;
            messageDiv.innerHTML = `<strong>${sender}:</strong> ${text}`;
            chatBox.appendChild(messageDiv);
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    </script>
</body>
</html>