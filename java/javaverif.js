function avancar(el) {
  // força 1 dígito e vai pro próximo
  el.value = el.value.slice(0,1);
  if (el.value.length === 1 && el.nextElementSibling) el.nextElementSibling.focus();
}

// Envia por fetch para validar
document.getElementById('btnEnviar').addEventListener('click', async function(){
  const inputs = document.querySelectorAll('#inputs input');
  let codigo = '';
  for (let i of inputs) {
    if (!i.value || i.value.length !== 1 || !/^\d$/.test(i.value)) {
      document.getElementById('msg').textContent = 'Preencha todos os 6 dígitos.';
      return;
    }
    codigo += i.value;
  }

  // Faz POST para validar_codigo.php (mesmo domínio)
  try {
    const resp = await fetch("validar_codigo.php", {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ codigo })
    });

    const data = await resp.json(); // o PHP retorna JSON (veja abaixo)
    if (data.success) {
    document.getElementById('msg').textContent = '✅ ' + data.message;

    setTimeout(() => {
        window.location.href = "index2.html?msg=" + encodeURIComponent("Conta criada com sucesso!");
    }, 10); // espera 1 segundo para mostrar a mensagem
}
 else {
      document.getElementById('msg').textContent = '❌ ' + data.message;
    }
  } catch (err) {
    document.getElementById('msg').textContent = 'Erro na conexão.';
    console.error(err);
  }
});