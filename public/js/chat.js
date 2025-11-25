let chatOpen = false; // Track if the chat window is open

// Function to open the chat popup
function openChatWindow() {
    const chatPopup = document.getElementById("chatPopup");
    if (!chatOpen) {
        chatPopup.style.display = "block";
        chatOpen = true;
    }
}

// Function to close the chat popup
function closeChatWindow() {
    const chatPopup = document.getElementById("chatPopup");
    if (chatOpen) {
        chatPopup.style.display = "none";
        chatOpen = false;
    }
}

// Function to send a message
function sendMessage(event) {
    event.preventDefault(); // Prevent form submission

    const messageInput = document.getElementById("messageInput");
    const messageText = messageInput.value.trim(); // Get message input value

    // Only send a message if there is text input
    if (messageText === "") {
        return; // Don't send an empty message
    }

    // Create and display the new message in the chat
    const chatMessages = document.getElementById("chatMessages");
    const newMessage = document.createElement("div");
    newMessage.classList.add("chat-message", "message-sent"); // Add classes for styling
    newMessage.innerText = messageText;
    chatMessages.appendChild(newMessage);

    // Scroll to the bottom of the chat to show the new message
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Clear the input field after sending the message
    messageInput.value = "";

    // Here, you can send the message to the server or handle it as needed.
    const orderId = {{ $order->id }};  // Use the order ID if applicable

    // Send message to the server using AJAX (fetch)
    fetch(`/orders/${orderId}/chat`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            body: messageText,  // Send the message text
        })
    })
    .then(response => response.json())
    .then(data => {
        // Handle server response, such as updating chat
        // You can append the server's response (e.g., message from admin) here if needed
    })
    .catch(error => {
        console.error('Error sending message:', error);
    });
}
