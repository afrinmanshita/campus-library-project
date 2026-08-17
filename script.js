// Enhanced Interactive JavaScript for Campus Library

// 1. Password Visibility Toggle
function showPassword(id, btnElement) {
    var passwordField = document.getElementById(id);
    if (!passwordField) return;

    if (passwordField.type === "password") {
        passwordField.type = "text";
        if (btnElement) btnElement.innerText = "Hide";
    } else {
        passwordField.type = "password";
        if (btnElement) btnElement.innerText = "Show";
    }
}

// 2. Real-Time Password Strength Helper
function checkPassword() {
    var password = document.getElementById("registerPassword");
    var message = document.getElementById("passwordMessage");

    if (!password || !message) return;

    if (password.value.length === 0) {
        message.innerHTML = "";
        message.className = "small-text";
    } else if (password.value.length < 6) {
        message.innerHTML = "Password is too short (minimum 6 characters required).";
        message.className = "password-warning";
    } else {
        message.innerHTML = "Password strength is acceptable.";
        message.className = "password-ok";
    }
}

// 3. Dynamic Textarea Character Counter
function updateCharCount() {
    var textarea = document.getElementById("itemDescription");
    var counter = document.getElementById("characterCount");
    if (textarea && counter) {
        var currentLength = textarea.value.length;
        var maxLength = textarea.getAttribute("maxlength") || 500;
        counter.innerHTML = currentLength + " / " + maxLength + " characters";
    }
}

// 4. Form Validations
function validateRegister() {
    var name = document.getElementById("registerName").value.trim();
    var email = document.getElementById("registerEmail").value.trim();
    var password = document.getElementById("registerPassword").value;

    if (name === "" || email === "" || password === "") {
        alert("Please complete all registration fields.");
        return false;
    }

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}

function validateLogin() {
    var email = document.getElementById("loginEmail").value.trim();
    var password = document.getElementById("loginPassword").value;

    if (email === "" || password === "") {
        alert("Please enter both email and password.");
        return false;
    }

    return true;
}

function validateItem() {
    var itemName = document.getElementById("itemName").value.trim();

    if (itemName === "") {
        alert("Please provide a name for the item.");
        return false;
    }

    return true;
}

// 5. Confirmation Dialogs
function confirmBorrow(itemName) {
    return confirm("Are you sure you want to borrow '" + itemName + "'?");
}

function confirmReturn(itemName) {
    return confirm("Are you sure you want to return '" + itemName + "'?");
}

function confirmLogout() {
    return confirm("Are you sure you want to logout?");
}

// 6. Combined Search and Owner Dropdown Filter
function filterItems() {
    var searchInput = document.getElementById("itemSearch");
    var ownerSelect = document.getElementById("ownerFilter");
    var items = document.getElementsByClassName("browse-item");

    var filterText = searchInput ? searchInput.value.toLowerCase().trim() : "";
    var selectedOwner = ownerSelect ? ownerSelect.value.toLowerCase().trim() : "";

    var count = 0;

    for (var i = 0; i < items.length; i++) {
        var itemContent = items[i].innerText.toLowerCase();
        var itemOwner = (items[i].getAttribute("data-owner") || "").toLowerCase();

        var matchesSearch = itemContent.indexOf(filterText) > -1;
        var matchesOwner = (selectedOwner === "" || itemOwner === selectedOwner);

        if (matchesSearch && matchesOwner) {
            items[i].style.display = "";
            count++;
        } else {
            items[i].style.display = "none";
        }
    }

    var resultCountEl = document.getElementById("resultCount");
    if (resultCountEl) {
        resultCountEl.innerHTML = count + " items shown";
    }
}

// 7. Auto-Dismiss Flash Messages
document.addEventListener("DOMContentLoaded", function () {
    var autoHideMessages = document.querySelectorAll(".auto-hide");

    autoHideMessages.forEach(function (msg) {
        setTimeout(function () {
            msg.classList.add("fade-out");
            setTimeout(function () {
                msg.style.display = "none";
            }, 500);
        }, 4000);
    });
});