(() => {
  const form = document.getElementById('contact-form');
  const alertEl = document.getElementById('contact-alert');
  if (!form || !alertEl) return;

  const showAlert = (message, type) => {
    alertEl.textContent = message;
    alertEl.classList.remove('d-none', 'alert-success', 'alert-danger');
    alertEl.classList.add(type === 'success' ? 'alert-success' : 'alert-danger');
  };

  const url = new URL(window.location.href);
  if (url.searchParams.get('sent') === '1') {
    showAlert('Thanks for your message. We will be in touch shortly.', 'success');
  } else if (url.searchParams.get('error') === '1') {
    showAlert('Sorry, something went wrong. Please try again or call us.', 'error');
  }

  form.addEventListener('submit', (event) => {
    let isValid = true;

    const name = form.querySelector('#contact_name');
    const email = form.querySelector('#contact_email');
    const phone = form.querySelector('#contact_phone');
    const message = form.querySelector('#contact_message');

    const emailValue = email.value.trim();
    const phoneValue = phone.value.trim();

    const clearField = (field) => {
      field.classList.remove('is-invalid');
    };

    const invalidateField = (field) => {
      field.classList.add('is-invalid');
      isValid = false;
    };

    [name, email, phone, message].forEach(clearField);

    if (!name.value.trim()) {
      invalidateField(name);
    }

    if (!message.value.trim()) {
      invalidateField(message);
    }

    if (!emailValue && !phoneValue) {
      invalidateField(email);
      invalidateField(phone);
    }

    if (emailValue && !email.checkValidity()) {
      invalidateField(email);
    }

    if (phoneValue && !phone.checkValidity()) {
      invalidateField(phone);
    }

    if (!isValid) {
      event.preventDefault();
      showAlert('Please complete the required fields before sending.', 'error');
    }
  });
})();
