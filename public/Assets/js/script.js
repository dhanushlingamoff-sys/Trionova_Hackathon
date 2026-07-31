let cashfree = null;

if (typeof Cashfree !== "undefined") {
  cashfree = Cashfree({
    mode: "production"
  });
  console.log("✅ Cashfree initialized", cashfree);
} else {
  console.error("❌ Cashfree SDK NOT loaded");
}

function scrollToField(input) {
  const field = input.closest(".field") || input;

  field.scrollIntoView({
    behavior: "smooth",
    block: "center"
  });

  setTimeout(() => {
    input.focus({ preventScroll: true });
  }, 300);
}



document.addEventListener("DOMContentLoaded", function () {


  // ========================================
  // Preloader
  // ========================================
  window.addEventListener("load", () => {
    const preloader = document.getElementById("preloader");
    preloader.classList.add("hide");
  });


  // ========================================
  // Navbar Scroll Effect
  // ========================================
  const navbar = document.getElementById('navbar');

  function handleScroll() {
    if (!navbar) return;

    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', handleScroll);

  // ========================================
  // Mobile Menu Toggle
  // ========================================
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileMenu = document.getElementById('mobileMenu');

  const mobile_close = document.querySelector(".mobile-menu-close");

  if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('active');
    });
  }

  if (mobile_close) {
    mobile_close.addEventListener('click', () => {
      mobileMenu.classList.remove('active');
    });
  }


  // Close mobile menu when clicking a link
  if (mobileMenu) {
    const mobileMenuLinks = mobileMenu.querySelectorAll('a');
    if (mobileMenuLinks) {
      mobileMenuLinks.forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.remove('active');
        });
      });
    }
  }


  // ========================================
  // Smooth Scroll for Anchor Links
  // ========================================
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });



  const form = document.getElementById("registerForm");
  const teamSizeSelect = document.getElementById("teamSize");
  const membersContainer = document.getElementById("membersContainer");

  if (!form || !teamSizeSelect || !membersContainer) return;

  /* ===============================
     FIELD WRAPPER + ERROR HANDLING
  =============================== */

  function getFieldWrapper(input) {
    let field = input.closest(".field");

    if (!field) {
      field = document.createElement("div");
      field.className = "field";
      input.parentNode.insertBefore(field, input);
      field.appendChild(input);
    }

    return field;
  }

  function showError(input, message) {
    clearError(input);

    const field = getFieldWrapper(input);
    const error = document.createElement("div");
    error.className = "error-text";
    error.textContent = message;

    input.classList.add("input-error");
    field.appendChild(error);
  }

  function clearError(input) {
    input.classList.remove("input-error");

    const field = input.closest(".field");
    if (!field) return;

    const error = field.querySelector(".error-text");
    if (error) error.remove();
  }

  /* ===============================
     SELECT COLOR CHANGE
  =============================== */

  teamSizeSelect.addEventListener("change", (e) => {
    e.target.style.color = e.target.value
      ? "hsl(210, 40%, 98%)"
      : "hsl(215, 20%, 65%)";
  });

  /* ===============================
     CLEAR ERROR ONLY WHEN VALID
  =============================== */

  document.addEventListener("input", (e) => {
    const el = e.target;
    if (!el.matches("input, select")) return;

    if (el.value.trim()) {
      clearError(el);
    }
  });


  /* ===============================
 LIVE TEAM NAME VALIDATION
=============================== */

  document.addEventListener("blur", (e) => {
    const input = e.target;
    if (input.name !== "teamName") return;

    if (!input.value.trim()) {
      showError(input, "Team name is required");
    } else {
      clearError(input);
    }
  }, true);


  /* ===============================
   LIVE COLLEGE NAME VALIDATION
  =============================== */

  document.addEventListener("blur", (e) => {
    const input = e.target;
    if (input.name !== "collegeName") return;

    if (!input.value.trim()) {
      showError(input, "College name is required");
    } else {
      clearError(input);
    }
  }, true);


  /* ===============================
    LIVE TEAM SIZE VALIDATION
  =============================== */


  document.addEventListener("blur", (e) => {
    const select = e.target;
    if (select.name !== "teamSize") return;

    if (!select.value) {
      showError(select, "Please select team size");
    } else {
      clearError(select);
    }
  }, true);

  teamSizeSelect.addEventListener("change", () => {
    if (!teamSizeSelect.value) {
      showError(teamSizeSelect, "Please select team size");
    } else {
      clearError(teamSizeSelect);
    }
  });


  /* ===============================
   LIVE NAME VALIDATION
  =============================== */

  document.addEventListener("blur", (e) => {
    const input = e.target;
    if (input.name !== "memberName[]") return;

    const value = input.value.trim();

    if (!value) {
      showError(input, "Full name is required");
    } else if (value.length < 3) {
      showError(input, "Name must be at least 3 characters");
    } else {
      clearError(input);
    }

  }, true);


  /* ===============================
   LIVE DEPT VALIDATION
  =============================== */

  document.addEventListener("blur", (e) => {
    const input = e.target;
    if (input.name !== "memberDept[]") return;

    const value = input.value.trim();

    if (!value) {
      showError(input, "Department required");
    } else {
      clearError(input);
    }
  }, true);


  /* ===============================
     LIVE EMAIL VALIDATION
  =============================== */

  document.addEventListener("blur", (e) => {
    const input = e.target;
    if (input.name !== "memberEmail[]") return;

    const value = input.value.trim();

    if (!value) {
      showError(input, "Email address is required");
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
      showError(input, "Enter a valid email address");
    } else {
      clearError(input);
    }
  }, true);

  /* ===============================
     LIVE PHONE VALIDATION
  =============================== */

  document.addEventListener("blur", (e) => {
    const input = e.target;
    if (input.name !== "memberPhone[]") return;

    let value = input.value.trim();

    // Optional: allow +91 or spaces
    value = value.replace(/\s+/g, "").replace(/^(\+91|91)/, "");

    if (!value) {
      showError(input, "Phone number is required");
    }
    else if (!/^[6-9]\d{9}$/.test(value)) {
      showError(input, "Enter a valid Indian mobile number");
    }
    else {
      clearError(input);
      input.value = value; // normalize value
    }
  }, true);


  /* ===============================
     GENERATE MEMBERS
  =============================== */

  teamSizeSelect.addEventListener("change", () => {
    const size = parseInt(teamSizeSelect.value);
    membersContainer.innerHTML = "";

    if (!size) return;

    for (let i = 0; i < size; i++) {
      const div = document.createElement("div");
      div.className = "card member-card";

      div.innerHTML = `
        <h4>Member ${i + 1} ${i === 0 ? "(Team Lead)" : ""}</h4>
        <div class="grid">
        <div class="field">
          <input name="memberName[]" placeholder="Full Name" />
          </div>
          <div class="field">
          <input name="memberPhone[]" placeholder="Phone Number" />
          </div>
          <div class="field">
          <input name="memberEmail[]" placeholder="Email Address" />
          </div>
          <div class="field">
          <input name="memberDept[]" placeholder="Department" />
          </div>
        </div>
      `;

      membersContainer.appendChild(div);
    }
  });

  function checkDuplicates(inputs, type) {
    const seen = new Map();
    let hasDuplicate = false;
    let firstErrorField = null;

    inputs.forEach((input, index) => {
      let value = input.value.trim();

      if (type === "phone") {
        value = value.replace(/\s+/g, "").replace(/^(\+91|91)/, "");
      } else {
        value = value.toLowerCase();
      }

      if (!value) return;

      if (seen.has(value)) {
        showError(input, `Duplicate ${type} number not allowed`);
        showError(seen.get(value), `Duplicate ${type} not allowed`);

        firstErrorField ??= seen.get(value);
        hasDuplicate = true;
      } else {
        seen.set(value, input);
      }
    });

    return { hasDuplicate, firstErrorField };
  }


  /* ===============================
     SUBMIT VALIDATION
  =============================== */

  if (form) {
    form.addEventListener("submit", async (e) => {

      // ========================================
      // REGISTRATION OPEN DATE
      // ========================================

      const registrationDate = new Date("2026-06-20");
      const currentDate = new Date();

      // STOP FORM BEFORE DATE
      if (currentDate < registrationDate) {

        e.preventDefault();

        // OPEN POPUP
        document.getElementById("hackathonPopup").style.display = "flex";

        return;
      }

      e.preventDefault();

      let hasError = false;
      let firstErrorField = null;

      /* ---------------- VALIDATION ---------------- */

      if (!form.teamName.value.trim()) {
        showError(form.teamName, "Team name is required");
        firstErrorField ??= form.teamName;
        hasError = true;
      }

      if (!form.collegeName.value.trim()) {
        showError(form.collegeName, "College name is required");
        firstErrorField ??= form.collegeName;
        hasError = true;
      }

      if (!teamSizeSelect.value) {
        showError(teamSizeSelect, "Please select team size");
        firstErrorField ??= teamSizeSelect;
        hasError = true;
      }

      const names = form.querySelectorAll("input[name='memberName[]']");
      const phones = form.querySelectorAll("input[name='memberPhone[]']");
      const emails = form.querySelectorAll("input[name='memberEmail[]']");
      const depts = form.querySelectorAll("input[name='memberDept[]']");

      names.forEach((input, i) => {
        if (!input.value.trim()) {
          showError(input, `Member ${i + 1} name is required`);
          firstErrorField ??= input;
          hasError = true;
        }
      });

      phones.forEach((input) => {
        let value = input.value.trim().replace(/\s+/g, "").replace(/^(\+91|91)/, "");
        if (!/^[6-9]\d{9}$/.test(value)) {
          showError(input, "Enter valid mobile number");
          firstErrorField ??= input;
          hasError = true;
        } else {
          input.value = value;
        }
      });
      const phoneCheck = checkDuplicates(phones, "phone");
      if (phoneCheck.hasDuplicate) {
        firstErrorField ??= phoneCheck.firstErrorField;
        hasError = true;
      }

      emails.forEach((input) => {
        const value = input.value.trim();
        if (!value || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
          showError(input, "Enter valid email");
          firstErrorField ??= input;
          hasError = true;
        }
      });

      const emailCheck = checkDuplicates(emails, "email");
      if (emailCheck.hasDuplicate) {
        firstErrorField ??= emailCheck.firstErrorField;
        hasError = true;
      }

      depts.forEach((input) => {
        if (!input.value.trim()) {
          showError(input, "Department required");
          firstErrorField ??= input;
          hasError = true;
        }
      });

      /* 🚀 SCROLL TO FIRST ERROR */
      if (hasError) {
        scrollToField(firstErrorField);
        return;
      }

      /* ---------------- BUTTON STATE ---------------- */
      const submitBtn = form.querySelector("button[type='submit']");
      submitBtn.disabled = true;
      submitBtn.textContent = "Redirecting to payment...";

      /* ---------------- CREATE PAYMENT ---------------- */
      let result;
      try {
        const response = await fetch("/create-payment", {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
          },
          body: new FormData(form)
        });

        result = await response.json();
        console.log("Payment session:", result);

      } catch (err) {
        console.error(err);
        alert("Server error");
        submitBtn.disabled = false;
        submitBtn.textContent = "Pay Now";
        return;
      }

      /* ---------------- PAYMENT ---------------- */

      // 1️⃣ Validate payment session
      const paymentSessionId = result?.payment_session_id;

      if (!paymentSessionId) {
        console.error("❌ payment_session_id missing", result);
        alert("Unable to start payment. Please try again.");
        submitBtn.disabled = false;
        submitBtn.textContent = "Pay Now";
        return;
      }

      // 2️⃣ Check Cashfree SDK instance
      if (typeof cashfree === "undefined" || !cashfree) {
        console.error("❌ Cashfree SDK not initialized");
        alert("Payment system not ready. Please refresh the page.");
        submitBtn.disabled = false;
        submitBtn.textContent = "Pay Now";
        return;
      }

      // 3️⃣ Trigger payment
      try {
        console.log("🚀 Redirecting to Cashfree Checkout");

        await cashfree.checkout({
          paymentSessionId: paymentSessionId,
          redirectTarget: "_self"
        });

      } catch (err) {
        console.error("❌ Cashfree checkout failed:", err);
        alert("Payment could not be started. Please try again.");
        submitBtn.disabled = false;
        submitBtn.textContent = "Pay Now";
      }

    });
  }


});



document.addEventListener("DOMContentLoaded", function () {

  const modal = document.getElementById("registerModal");

  setTimeout(() => {
    modal.style.display = "flex";
  }, 10000);

  // Close when clicking outside
  // window.addEventListener("click", function (e) {
  //   if (e.target === modal) {
  //     modal.style.display = "none";
  //   }
  // });

});

// Close function
function closeModal() {
  document.getElementById("registerModal").style.display = "none";
}

// open function
function openModal() {
  document.getElementById("registerModal").style.display = "flex";
}


// Resgitration form //

document.addEventListener("DOMContentLoaded", function () {
  const select = document.querySelector(".register-select");

  if (!select) return;

  function toggleClass() {
    select.classList.toggle("active", select.value !== "");
  }

  // Initial state
  toggleClass();

  // On change
  select.addEventListener("change", toggleClass);
});

const form = document.getElementById("Registration_Form");
const submitBtn = form.querySelector('button[type="submit"]');

form.addEventListener("submit", function (e) {
  e.preventDefault();

  let isValid = true;

  const name = form.querySelector('input[name="full_name"]');
  const email = form.querySelector('input[name="email"]');
  const phone = form.querySelector('input[name="phone"]');
  const category = form.querySelector('select[name="category"]');

  // Remove old errors
  document.querySelectorAll(".error-msg").forEach(el => el.remove());

  function showError(input, message) {
    const error = document.createElement("small");
    error.classList.add("error-msg");
    error.innerText = message;
    input.classList.add("error");
    input.closest(".form-group").appendChild(error);
    isValid = false;
  }

  if (name.value.trim().length < 3) showError(name, "Name must be at least 3 characters");
  const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  if (!emailRegex.test(email.value.trim())) showError(email, "Enter a valid email");
  const phoneRegex = /^[6-9]\d{9}$/;
  if (!phoneRegex.test(phone.value.trim())) showError(phone, "Enter a valid 10-digit Indian number");
  if (category.value === "") showError(category, "Please select a category");

  if (!isValid) return;

  // Loading state
  submitBtn.disabled = true;
  submitBtn.innerText = "Submitting...";

  fetch(form.action, {
    method: form.method,
    body: new FormData(form)
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        // Reset form
        form.reset();
        // Redirect
        window.location.href = data.redirect;
      } else {
        submitBtn.disabled = false;
        submitBtn.innerText = "Submit";
      }
    })
    .catch(err => {
      console.error(err);
      submitBtn.disabled = false;
      submitBtn.innerText = "Submit";
    });
});

form.querySelectorAll("input, select").forEach(field => {
  field.addEventListener("input", () => {
    field.classList.remove("error");
    const err = field.parentNode.querySelector(".error-msg");
    if (err) err.remove();
  });
});


//             Registration Form                //


// document.addEventListener("DOMContentLoaded", function () {

//   const form = document.getElementById("registerForm");

//   form.addEventListener("submit", function (e) {
//     let isValid = true;

//     const name = form.querySelector("input[name='name']");
//     const email = form.querySelector("input[name='email']");
//     const phone = form.querySelector("input[name='phone']");

//     // Remove old errors
//     form.querySelectorAll(".error-message").forEach(el => el.remove());

//     function showError(input, message) {
//       const error = document.createElement("div");
//       error.className = "error-message";
//       error.style.color = "red";
//       error.style.fontSize = "13px";
//       error.style.marginTop = "5px";
//       error.innerText = message;

//       input.parentElement.appendChild(error);
//       input.style.border = "1px solid red";
//     }

//     function clearError(input) {
//       input.style.border = "";
//     }

//     // NAME
//     if (name.value.trim() === "") {
//       showError(name, "Name is required");
//       isValid = false;
//     } else if (!/^[a-zA-Z\s]+$/.test(name.value)) {
//       showError(name, "Only letters allowed");
//       isValid = false;
//     } else if (name.value.length < 3) {
//       showError(name, "Minimum 3 characters required");
//       isValid = false;
//     } else {
//       clearError(name);
//     }

//     // EMAIL
//     const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//     if (email.value.trim() === "") {
//       showError(email, "Email is required");
//       isValid = false;
//     } else if (!emailPattern.test(email.value)) {
//       showError(email, "Enter a valid email");
//       isValid = false;
//     } else {
//       clearError(email);
//     }

//     // PHONE
//     const phonePattern = /^[6-9]\d{9}$/;
//     if (phone.value.trim() === "") {
//       showError(phone, "Phone is required");
//       isValid = false;
//     } else if (!phonePattern.test(phone.value)) {
//       showError(phone, "Enter valid 10-digit number");
//       isValid = false;
//     } else {
//       clearError(phone);
//     }

//     // STOP submit
//     if (!isValid) {
//       e.preventDefault();
//     }
//   });

// });


// let cashfree = null;

// if (typeof Cashfree !== "undefined") {
//     cashfree = Cashfree({
//         mode: "sandbox"
//     });
// }

document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("registerForm");

  const eventInput = document.getElementById("eventName");
  const amountInput = document.getElementById("eventAmount");

  // OPEN POPUP FROM BUTTONS
  document.querySelectorAll(".register-btn, .open-course-form").forEach(btn => {
    btn.addEventListener("click", function () {

      const eventName = this.getAttribute("data-event");
      const amount = this.getAttribute("data-amount");

      eventInput.value = eventName;
      amountInput.value = amount;

      document.getElementById("registerModal2").classList.add("show");
    });
  });

  form.addEventListener("submit", async function (e) {
    e.preventDefault();

    let isValid = true;

    const name = form.querySelector("input[name='name']");
    const email = form.querySelector("input[name='email']");
    const phone = form.querySelector("input[name='phone']");

    const submitBtn = document.getElementById("submitBtn");

    form.querySelectorAll(".error-message").forEach(el => el.remove());

    function showError(input, message) {
      const error = document.createElement("div");
      error.className = "error-message";
      error.style.color = "red";
      error.style.fontSize = "13px";
      error.style.marginTop = "5px";
      error.innerText = message;

      input.parentElement.appendChild(error);
      input.style.border = "1px solid red";
    }

    function clearError(input) {
      input.style.border = "";
    }

    // NAME
    if (name.value.trim() === "") {
      showError(name, "Name is required");
      isValid = false;
    } else if (!/^[a-zA-Z\s]+$/.test(name.value)) {
      showError(name, "Only letters allowed");
      isValid = false;
    } else if (name.value.length < 3) {
      showError(name, "Minimum 3 characters required");
      isValid = false;
    } else {
      clearError(name);
    }

    // EMAIL
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email.value.trim() === "") {
      showError(email, "Email is required");
      isValid = false;
    } else if (!emailPattern.test(email.value)) {
      showError(email, "Enter valid email");
      isValid = false;
    } else {
      clearError(email);
    }

    // PHONE
    const phonePattern = /^[6-9]\d{9}$/;
    if (phone.value.trim() === "") {
      showError(phone, "Phone is required");
      isValid = false;
    } else if (!phonePattern.test(phone.value)) {
      showError(phone, "Enter valid number");
      isValid = false;
    } else {
      clearError(phone);
    }

    if (!isValid) return;

    submitBtn.disabled = true;
    submitBtn.innerText = "Redirecting to Payment...";

    try {
      const response = await fetch("/course-payment", {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
        },
        body: new FormData(form)
      });

      const result = await response.json();

      if (!result.payment_session_id) {
        alert("Payment session failed");
        return;
      }

      await cashfree.checkout({
        paymentSessionId: result.payment_session_id,
        redirectTarget: "_self"
      });

    } catch (error) {
      console.error(error);
      alert("Something went wrong");

      submitBtn.disabled = false;
      submitBtn.innerText = "Proceed to Payment";
    }

  });

});


