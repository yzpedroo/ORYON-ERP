// Referências aos campos, mensagens e controles presentes no index.html.
const form = document.querySelector('#login-form');
const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#senha');
const statusMessage = document.querySelector('#form-status');
const togglePassword = document.querySelector('.toggle-password');

// Mostra ou remove a mensagem de validação associada a um campo.
function showFieldError(input, message) {
  const error = document.querySelector(`#${input.id}-error`);
  error.textContent = message;
  input.setAttribute('aria-invalid', message ? 'true' : 'false');
}

// Atalhos usados quando a pessoa começa a corrigir um campo.
function clearFieldError(input) {
  showFieldError(input, '');
}

emailInput.addEventListener('input', () => clearFieldError(emailInput));
passwordInput.addEventListener('input', () => clearFieldError(passwordInput));

// Alterna entre senha oculta e visível e atualiza os rótulos acessíveis.
togglePassword.addEventListener('click', () => {
  const isVisible = passwordInput.type === 'text';
  passwordInput.type = isVisible ? 'password' : 'text';
  togglePassword.textContent = isVisible ? 'Mostrar' : 'Ocultar';
  togglePassword.setAttribute('aria-label', isVisible ? 'Mostrar senha' : 'Ocultar senha');
  togglePassword.setAttribute('aria-pressed', String(!isVisible));
});

// Valida os dados localmente; a autenticação real será conectada depois.
form.addEventListener('submit', (event) => {
  event.preventDefault();
  statusMessage.textContent = '';

  const email = emailInput.value.trim();
  const password = passwordInput.value;
  let isValid = true;

  if (!email) {
    showFieldError(emailInput, 'Informe seu e-mail.');
    isValid = false;
  } else if (!emailInput.validity.valid) {
    showFieldError(emailInput, 'Digite um e-mail válido.');
    isValid = false;
  } else {
    clearFieldError(emailInput);
  }

  if (!password.trim()) {
    showFieldError(passwordInput, 'Informe sua senha.');
    isValid = false;
  } else {
    clearFieldError(passwordInput);
  }

  if (!isValid) {
    statusMessage.textContent = 'Revise os campos indicados para continuar.';
    const firstInvalidField = form.querySelector('[aria-invalid="true"]');
    firstInvalidField?.focus();
    return;
  }

  statusMessage.textContent = 'Os campos estão preenchidos. A autenticação será habilitada em uma próxima etapa.';
});
