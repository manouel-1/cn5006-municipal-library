document.addEventListener('DOMContentLoaded', () => {
  const regForm = document.getElementById('register-form');
  if (regForm) {
    regForm.addEventListener('submit', (event) => {
      const username = document.getElementById('username')?.value.trim() ?? '';
      const email = document.getElementById('email')?.value.trim() ?? '';
      const password = document.getElementById('password')?.value ?? '';
      const role = document.getElementById('role')?.value ?? '';
      const code = document.getElementById('reg_code')?.value.trim() ?? '';
      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      const codeOk = (role === 'member' && code === 'MEMB2026') || (role === 'librarian' && code === 'LIBR2026');
      if (username.length < 3 || !emailOk || password.length < 8 || !codeOk) {
        event.preventDefault();
        alert('Ελέγξτε τα πεδία της φόρμας (username ≥ 3, έγκυρο email, password ≥ 8, σωστός κωδικός ρόλου).');
      }
    });
  }
  const loginForm = document.getElementById('login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', (event) => {
      const email = document.getElementById('email')?.value.trim() ?? '';
      const password = document.getElementById('password')?.value ?? '';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || password.length === 0) {
        event.preventDefault();
        alert('Συμπληρώστε έγκυρο email και password.');
      }
    });
  }
});
