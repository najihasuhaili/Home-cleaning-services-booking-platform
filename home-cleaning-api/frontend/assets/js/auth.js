const BASE_URL = "http://localhost:8080/home-cleaning-api/api";

function showMessage(id, text, type = "success") {
    const msg = document.getElementById(id);
    msg.className = `message ${type}`;
    msg.innerText = text;
    msg.style.display = "block";
}

function hideMessage(id) {
    const msg = document.getElementById(id);
    msg.style.display = "none";
}

async function registerUser(event) {
    event.preventDefault();
    hideMessage("registerMessage");

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const password = document.getElementById("password").value.trim();

    try {
        const response = await fetch(`${BASE_URL}/auth/register.php`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ name, email, phone, password })
        });

        const text = await response.text();
        console.log("REGISTER RAW RESPONSE:", text);

        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            showMessage("registerMessage", "Server returned invalid response. Check PHP/API.", "error");
            return;
        }

        if (data.status === "success") {
            showMessage("registerMessage", data.message, "success");
            document.getElementById("registerForm").reset();

            setTimeout(() => {
                window.location.href = "login.html";
            }, 1500);
        } else {
            showMessage("registerMessage", data.message || "Registration failed", "error");
        }
    } catch (error) {
        console.error("REGISTER ERROR:", error);
        showMessage("registerMessage", "Something went wrong. Check console / API path.", "error");
    }
}

async function loginUser(event, roleType = "customer") {
    event.preventDefault();
    hideMessage("loginMessage");

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    try {
        const response = await fetch(`${BASE_URL}/auth/login.php`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ email, password })
        });

        const text = await response.text();
        console.log("LOGIN RAW RESPONSE:", text);

        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            showMessage("loginMessage", "Server returned invalid response. Check PHP/API.", "error");
            return;
        }

        if (data.status === "success") {
            if (data.role !== roleType) {
                showMessage("loginMessage", `This login is only for ${roleType}.`, "error");
                return;
            }

            localStorage.setItem("token", data.token);
            localStorage.setItem("role", data.role);
            localStorage.setItem("userName", data.user.name);
            localStorage.setItem("userEmail", data.user.email);

            showMessage("loginMessage", "Login successful! Redirecting...", "success");

            setTimeout(() => {
                if (roleType === "admin") {
                    window.location.href = "../admin/dashboard.html";
                } else {
                    window.location.href = "index.html";
                }
            }, 1200);
        } else {
            showMessage("loginMessage", data.message || "Login failed", "error");
        }
    } catch (error) {
        console.error("LOGIN ERROR:", error);
        showMessage("loginMessage", "Something went wrong. Check console / API path.", "error");
    }
}