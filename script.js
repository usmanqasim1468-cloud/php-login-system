/* ---------------------------------------------------
   CLIENT-SIDE LOGIC
   ---------------------------------------------------
*/

// Track the previous form to support the "Back" button in FAQs
let lastActiveForm = 'login-form';

// 1. Switch between Login/Register forms
function showForm(formId) {
    if (formId !== 'faq-form') {
        lastActiveForm = formId;
    }

    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}

// 2. Show FAQ specifically
function showFAQ() {
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById('faq-form').classList.add("active");
}

// 3. Return from FAQ to the previous screen
function goBackFromFAQ() {
    showForm(lastActiveForm);
}

// 4. Refresh Captcha Function
function refreshCaptcha() {
    const img = document.getElementById('captcha-img');
    img.src = 'captcha.php?' + new Date().getTime();
}

// 5. Initialize Event Listeners when DOM is loaded
document.addEventListener("DOMContentLoaded", function() {
    
    // Set initial active form for history tracking
    if(document.getElementById("register-form").classList.contains("active")){
        lastActiveForm = "register-form";
    } else {
        lastActiveForm = "login-form";
    }

    // --- FAQ ACCORDION LOGIC (NEW) ---
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            // Find the parent .faq-item
            const parent = this.parentElement;

            // Optional: Close other FAQs when one opens (Accordion style)
            // If you want multiple to stay open, remove this loop:
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== parent) {
                    item.classList.remove('open');
                }
            });

            // Toggle the 'open' class on the clicked item
            parent.classList.toggle('open');
        });
    });

    // --- ADMIN PIN TOGGLE LOGIC ---
    const roleSelect = document.getElementById("role-select");
    const pinInput = document.getElementById("admin-pin");

    if(roleSelect && pinInput) {
        roleSelect.addEventListener("change", function() {
            if(this.value === "admin") {
                pinInput.style.display = "block";
                pinInput.required = true;
            } else {
                pinInput.style.display = "none";
                pinInput.required = false;
                pinInput.value = ""; 
            }
        });
    }

    // --- PASSWORD STRENGTH LOGIC ---
    const passwordInput = document.getElementById("reg-password");
    const messageBox = document.getElementById("pass-message");
    const registerButton = document.getElementById("reg-btn");

    if(passwordInput) {
        passwordInput.addEventListener("keyup", function() {
            const val = passwordInput.value;
            // Regex: Min 8 chars, 1 Upper, 1 Lower, 1 Number, 1 Symbol
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

            if (regex.test(val)) {
                messageBox.textContent = "Strong password";
                messageBox.classList.add("valid");
                messageBox.style.color = "#51cf66"; 
                registerButton.disabled = false;
            } else {
                messageBox.textContent = "Must be 8+ chars: Uppercase, Lowercase, Number, & Symbol (@#$)";
                messageBox.classList.remove("valid");
                messageBox.style.color = "#ff6b6b"; 
                registerButton.disabled = true;
            }
        });
    }
});