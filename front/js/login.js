if (document.querySelector('#login')) {
  let inputs = $('input').forEach(input => {
    input.addEventListener('click', () => {
      input.classList.add('active');
    });
    input.addEventListener('focus', () => {
      input.classList.add('active');
    });
    input.addEventListener('blur', () => {
      if (input.value.length == 0) {
        input.classList.remove('active');
      }
    });
  });
}