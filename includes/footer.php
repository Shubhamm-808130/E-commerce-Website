<!-- FOOTER -->
<div class="footer">
  <div class="footer-column">
    <div class="footer-section">
      <h3>Corporate Office</h3>
      <p>B 32/54 k-1, Behind Sankat Mochan Mandir,<br>
        Saket Nagar Colony, Pahalwan Dairy Old Building, 1st Floor,<br>
        Varanasi, 221005, Uttar Pradesh, India</p>
      <div class="contact-icons">
        <img src="https://img.icons8.com/ios-filled/50/phone.png" />
        <span>+91 80813 05371</span>
      </div>
      <div class="contact-icons">
        <img src="https://img.icons8.com/ios-filled/50/email.png" />
        <span>office@laddoohomemaid.com</span>
      </div>
    </div>
    <div class="footer-section">
      <h3>Customer Care</h3>
      <div class="contact-icons">
        <img src="https://img.icons8.com/ios-filled/50/phone.png" />
        <span>+91 84179 70034</span>
      </div>
      <div class="contact-icons">
        <img src="https://img.icons8.com/ios-filled/50/email.png" />
        <span>office@laddoohomemaid.com</span>
      </div>
    </div>
  </div>
  <div class="footer-column">
    <div class="footer-section">
      <h3>Products</h3>
      <a href="category.php?cat_id=1">Classic Laddoo</a>
      <a href="category.php?cat_id=2">Dry Fruits</a>
    </div>
    <div class="footer-section">
      <h3>Policies</h3>
      <a href="privacy_policy.php">Privacy Policy</a>
      <a href="terms_and_conditions.php">Terms and Conditions</a>
      <a href="shipping_policy.php">Shipping Policy</a>
      <a href="payment_policy.php">Payment Policy</a>
      <a href="refund_policy.php">Refund Policy</a>
    </div>
  </div>
  <div class="footer-column">
    <div class="footer-section">
      <h3>Shop Online</h3>
      <a href="#">Pan India</a>
      <a href="#">Delhi</a>
      <a href="#">Uttar Pradesh</a>
      <a href="#">Kolkata</a>
      <a href="#">Bangalore</a>
    </div>
  </div>
  <div class="footer-column right-section">
    <div class="footer-section">
      <h3>Quick Links</h3>
      <a href="about_us.php">About Us</a>
      <a href="contact_us.php">Contact Us</a>
      <a href="store_locations.php">Store Locations</a>
      <a href="safety_guidelines.php">Safety Guidelines</a>
    </div>
    <div class="footer-section">
      <h3>Follow Us</h3>
      <div class="footer-icons">
        <img src="https://img.icons8.com/color/48/facebook-new.png" />
        <img src="https://img.icons8.com/color/48/youtube-play.png" />
        <img src="https://img.icons8.com/color/48/whatsapp.png" />
        <img src="https://img.icons8.com/color/48/instagram-new.png" />
      </div>
    </div>
    <div class="footer-section">
      <h3>Payment Options</h3>
      <div class="payment-icons">
        <img src="https://img.icons8.com/color/48/visa.png">
        <img src="https://img.icons8.com/color/48/mastercard-logo.png">
        <img src="https://img.icons8.com/color/48/google-pay-india.png">
        <img src="https://img.icons8.com/color/48/amazon.png">
        <img src="https://img.icons8.com/color/48/apple-pay.png">
        <img src="https://img.icons8.com/color/48/paypal.png">
      </div>
    </div>
  </div>
</div>
<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- ========================================== -->
<!-- PREMIUM AI CHATBOT WIDGET -->
<!-- ========================================== -->
<div id="ai-chatbot-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 10000; font-family: 'Segoe UI', Arial, sans-serif;">
  <!-- Chatbot Floating Button -->
  <button id="ai-chat-trigger" style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #ffca28, #f57c00); border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.2); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 28px; transition: transform 0.3s ease; outline: none;">
    🤖
  </button>
  <!-- Chat window -->
  <div id="ai-chat-window" style="display: none; width: 350px; height: 450px; background: #fff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.15); flex-direction: column; overflow: hidden; position: absolute; bottom: 75px; right: 0; border: 1px solid #e2e8f0; transition: all 0.3s ease;">
    <!-- Chat Header -->
    <div style="background: linear-gradient(135deg, #ffca28, #f57c00); color: #000; padding: 15px; display: flex; justify-content: space-between; align-items: center; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
      <div style="display: flex; align-items: center; gap: 8px;">
        <span>🍬</span>
        <div>
          <div style="font-size: 15px; font-weight: 700; color: #fff;">Laddoo Helper</div>
          <div style="font-size: 11px; font-weight: normal; color: #fffefe; display: flex; align-items: center; gap: 4px;">
            <span style="width: 6px; height: 6px; background: #00ff00; border-radius: 50%; display: inline-block;"></span> Online AI
          </div>
        </div>
      </div>
      <button id="ai-chat-close" style="background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; outline: none; padding: 0;">&times;</button>
    </div>
    <!-- Chat Messages area -->
    <div id="ai-chat-messages" style="flex: 1; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #f8fafc;">
      <!-- Welcome Message -->
      <div style="align-self: flex-start; background: #fff; border: 1px solid #e2e8f0; color: #334155; padding: 10px 14px; border-radius: 12px 12px 12px 0px; max-width: 80%; font-size: 13.5px; box-shadow: 0 1px 2px rgba(0,0,0,0.02); line-height: 1.4;">
        Namaste! 🙏 Welcome to Laddoo Store. Mai aapki Sweets select karne aur order info tracking me help kar sakta hu. Poochiye! 🍬
      </div>
    </div>
    <!-- Chat Input Area -->
    <div style="padding: 10px; border-top: 1px solid #edf2f7; display: flex; gap: 8px; background: #fff; align-items: center;">
      <input type="text" id="ai-chat-input" placeholder="Type a message..." style="flex: 1; border: 1px solid #cbd5e1; padding: 10px 12px; border-radius: 20px; font-size: 13.5px; outline: none; box-sizing: border-box; transition: border-color 0.2s;">
      <button id="ai-chat-send" style="background: #f57c00; border: none; color: #fff; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; outline: none; transition: transform 0.2s;">
        <span style="font-size: 16px; margin-left: 2px;">➤</span>
      </button>
    </div>
  </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const trigger = document.getElementById("ai-chat-trigger");
  const win = document.getElementById("ai-chat-window");
  const close = document.getElementById("ai-chat-close");
  const send = document.getElementById("ai-chat-send");
  const input = document.getElementById("ai-chat-input");
  const msgArea = document.getElementById("ai-chat-messages");

  // Toggle chat window
  trigger.addEventListener("click", () => {
    if (win.style.display === "none" || win.style.display === "") {
      win.style.display = "flex";
      trigger.style.transform = "rotate(90deg)";
      input.focus();
    } else {
      win.style.display = "none";
      trigger.style.transform = "rotate(0deg)";
    }
  });

  close.addEventListener("click", () => {
    win.style.display = "none";
    trigger.style.transform = "rotate(0deg)";
  });

  // Handle Send Message
  function sendMessage() {
    const text = input.value.trim();
    if (!text) return;

    // Append User Message
    appendMessage(text, 'user');
    input.value = '';

    // Append Typing Indicator
    const typingId = appendTypingIndicator();

    // Call AJAX Backend
    const formData = new FormData();
    formData.append('message', text);

    fetch('ai_chatbot.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      removeTypingIndicator(typingId);
      appendMessage(data.reply, 'ai');
    })
    .catch(() => {
      removeTypingIndicator(typingId);
      appendMessage("Something went wrong. Please check your network connection! 🍬", 'ai');
    });
  }

  function appendMessage(text, sender) {
    const div = document.createElement("div");
    if (sender === 'user') {
      div.style.alignSelf = "flex-end";
      div.style.background = "#f57c00";
      div.style.color = "#fff";
      div.style.padding = "10px 14px";
      div.style.borderRadius = "12px 12px 0px 12px";
      div.style.boxShadow = "0 2px 4px rgba(245, 124, 0, 0.2)";
    } else {
      div.style.alignSelf = "flex-start";
      div.style.background = "#fff";
      div.style.color = "#334155";
      div.style.border = "1px solid #e2e8f0";
      div.style.padding = "10px 14px";
      div.style.borderRadius = "12px 12px 12px 0px";
      div.style.boxShadow = "0 1px 2px rgba(0,0,0,0.02)";
    }
    div.style.maxWidth = "80%";
    div.style.fontSize = "13.5px";
    div.style.lineHeight = "1.4";
    div.innerHTML = parseLinks(text);
    msgArea.appendChild(div);
    msgArea.scrollTop = msgArea.scrollHeight;
  }

  function appendTypingIndicator() {
    const id = "typing-" + Date.now();
    const div = document.createElement("div");
    div.id = id;
    div.style.alignSelf = "flex-start";
    div.style.background = "#fff";
    div.style.border = "1px solid #e2e8f0";
    div.style.padding = "10px 14px";
    div.style.borderRadius = "12px 12px 12px 0px";
    div.style.color = "#64748b";
    div.style.fontSize = "13px";
    div.style.fontStyle = "italic";
    div.innerHTML = "Typing sweets helper...";
    msgArea.appendChild(div);
    msgArea.scrollTop = msgArea.scrollHeight;
    return id;
  }

  function removeTypingIndicator(id) {
    const indicator = document.getElementById(id);
    if (indicator) {
      indicator.remove();
    }
  }

  function parseLinks(text) {
    // Simple helper to convert raw URLs or mentions to clickable links if returned by Gemini
    return text.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color:#f57c00; font-weight:bold;">Link</a>');
  }

  send.addEventListener("click", sendMessage);
  input.addEventListener("keypress", (e) => {
    if (e.key === "Enter") {
      sendMessage();
    }
  });
});
</script>

<!-- DPDP Act 2023 Privacy & Cookie Consent Banner -->
<div id="dpdpConsentBanner" style="display:none; position:fixed; bottom:16px; left:16px; right:16px; max-width:720px; margin:0 auto; background:#0f172a; color:#f8fafc; padding:14px 18px; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.28); z-index:9998; font-size:13px; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap;">
  <div style="flex:1; min-width:220px; line-height:1.5;">
    <strong>Privacy Notice (DPDP Act 2023):</strong> We use essential session cookies and basic analytics to manage your cart, orders, and site security. Location access is optional and only requested via browser permission. Read our <a href="/Laddoo/privacy_policy.php" onclick="this.href=window.location.hostname==='localhost'?'/Laddoo/privacy_policy.php':'/privacy_policy.php'" style="color:#ffb74d; text-decoration:underline;">Privacy Policy</a>.
  </div>
  <div style="display:flex; gap:8px; flex-shrink:0;">
    <button id="dpdpAcceptBtn" type="button" style="background:#ff8f00; color:#fff; border:none; padding:7px 16px; border-radius:8px; font-weight:600; cursor:pointer;">I Agree</button>
  </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const banner = document.getElementById("dpdpConsentBanner");
  const acceptBtn = document.getElementById("dpdpAcceptBtn");
  if (!banner || !acceptBtn) return;
  if (!localStorage.getItem("dpdp_consent_accepted")) {
    banner.style.display = "flex";
  }
  acceptBtn.addEventListener("click", function() {
    localStorage.setItem("dpdp_consent_accepted", "1");
    banner.style.display = "none";
  });
});
</script>
</body>
</html>