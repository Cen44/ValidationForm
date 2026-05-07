const form = document.querySelector('.student-form');

if (form) {
  const rules = {
    full_name: {
      pattern: /^[a-zA-Z\s'-]{2,80}$/,
      message: 'Enter a valid name.',
    },
    email: {
      pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
      message: 'Enter a valid email address.',
    },
    course: {
      pattern: /^[a-zA-Z0-9\s#&().+-]{2,80}$/,
      message: 'Enter a valid course name.',
    },
    phone: {
      pattern: /^[0-9+\s-]{7,20}$/,
      message: 'Enter a valid phone number.',
    },
  };

  const showError = (input, message) => {
    const error = input.parentElement.querySelector('.error');
    input.classList.toggle('invalid', Boolean(message));
    error.textContent = message;
  };

  const validateInput = (input) => {
    const value = input.value.trim();
    const rule = rules[input.name];

    if (!rule) {
      return true;
    }

    if (!value || !rule.pattern.test(value)) {
      showError(input, rule.message);
      return false;
    }

    showError(input, '');
    return true;
  };

  form.querySelectorAll('input').forEach((input) => {
    input.addEventListener('input', () => validateInput(input));
  });

  form.addEventListener('submit', (event) => {
    const isValid = [...form.querySelectorAll('input')].every(validateInput);

    if (!isValid) {
      event.preventDefault();
    }
  });
}

