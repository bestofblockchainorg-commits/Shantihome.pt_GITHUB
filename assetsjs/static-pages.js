document.addEventListener("submit", (event) => {
  const form = event.target;
  const emailField = form.querySelector('input[name="maddress"]');
  if (!emailField) return;

  event.preventDefault();
  const email = emailField.value.trim();
  if (!email) return;

  const subject = encodeURIComponent("Website newsletter subscription");
  const body = encodeURIComponent("Please add this address to the newsletter list:\n" + email);
  window.location.href = "mailto:shantihome.pt@gmail.com?subject=" + subject + "&body=" + body;

  let status = form.querySelector("[data-static-form-status]");
  if (!status) {
    status = document.createElement("p");
    status.dataset.staticFormStatus = "";
    status.setAttribute("role", "status");
    form.append(status);
  }
  status.textContent = "Your email app will open with a subscription request ready to send.";
});
