const userId = document.body.dataset.userid;

const ws = new WebSocket("ws://localhost:8080?user_id=" + userId);

document.getElementById("chatForm").addEventListener("submit", function (e) {
    e.preventDefault(); // ⛔ يمنع refresh

    const input = document.getElementById("messageInput");
    const message = input.value.trim();

    if (!message) return;

    ws.send(JSON.stringify({
        message: message
    }));

    input.value = "";
});

ws.onmessage = (e) => {
    const data = JSON.parse(e.data);

    const chatBox = document.querySelector(".flex-1.overflow-y-auto.p-4");
    const isMe = data.user_id == userId;

    const div = document.createElement("div");
    div.className = isMe
        ? "flex items-start justify-end gap-3 w-full"
        : "flex items-start gap-3 w-full";

    div.innerHTML = isMe
        ? `
        <div class="bg-blue-500 p-3 rounded-lg shadow">
            <div class="text-white text-sm">${data.message}</div>
            <div class="text-xs text-gray-200 text-right">${data.time}</div>
        </div>`
        : `
        <div class="bg-white p-3 rounded-lg shadow">
            <div class="text-sm text-gray-800">${data.message}</div>
            <div class="text-xs text-gray-400">${data.time}</div>
        </div>`;

    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
};
