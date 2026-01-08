import "./bootstrap";

console.log("Echo Script Loaded"); // <--- Add this!

window.Echo.join("presence.status")
    .here((users) => {
        console.log("Initial users online:", users);
        users.forEach((user) => setOnline(user.id));
    })
    .joining((user) => {
        console.log("User joined:", user.name);
        setOnline(user.id);
    })
    .leaving((user) => {
        console.log("User left:", user.name);
        setOffline(user.id);
    })
    .error((error) => {
        console.error("Connection error:", error);
    });

function setOnline(userId) {
    const el = document.getElementById("user-" + userId);
    if (el) {
        el.innerHTML = '<span class="badge bg-success">Online</span>';
    }
}

function setOffline(userId) {
    const el = document.getElementById("user-" + userId);
    if (el) {
        el.innerHTML = '<span class="badge bg-secondary">Offline</span>';
    }
}
