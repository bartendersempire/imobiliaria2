document.addEventListener("DOMContentLoaded", function () {

    console.log("JS carregado");

    const teste = document.getElementById('teste');
    const senha = document.getElementById('senha');
    const confisenha = document.getElementById('confisenha');
    const botao = document.getElementById('botaoCriar');
    const nome = document.getElementById('nome');
    const msg = document.getElementById("msgSenha");

    botao.disabled = true;

    function validarSenha() {
        if (senha.value !== confisenha.value) {
            msg.innerText = "As senhas não coincidem!";
     
            return false;
        }
        return true;
    }

    function verificarCampos() {

        const testeOK = teste.value.trim() !== "";
        const nomeOK = nome.value.trim() !== "";
        const senhaOK = senha.value.trim().length >= 8;
        const confirmaOK = confisenha.value.trim() !== "";
        const senhasiguais = senha.value === confisenha.value;

        if (senha.value.length < 8 && senha.value !== "") {
            msg.textContent = "A senha deve ter no mínimo 8 caracteres!";
            msg.className = "msg msg-fraca";
        } 
        else if (!senhasiguais && confisenha.value !== "") {
            msg.textContent = "As senhas não coincidem!";
                   msg.className = "msg msg-erro";
        } 
        else {
            msg.textContent = "";
            msg.className = "msg";
        }

        if (testeOK && nomeOK && senhaOK && confirmaOK && senhasiguais) {
            botao.disabled = false;
        } else {
            botao.disabled = true;
        }
    }











    
    function toggleSenha() {
    const senha = document.getElementById("senha");

    if (senha.type === "password") {
        senha.type = "text";
    } else {
        senha.type = "password";
    }
}

function toggleConfirma() {
    const conf = document.getElementById("confisenha");

    if (conf.type === "password") {
        conf.type = "text";
    } else {
        conf.type = "password";
    }
}

    teste.addEventListener('input', verificarCampos);
    senha.addEventListener('input', verificarCampos);
    nome.addEventListener('input', verificarCampos);
    confisenha.addEventListener('input', verificarCampos);

    // IMPORTANTE: deixa a função acessível pro HTML
    window.validarSenha = validarSenha;
    window.toggleSenha = toggleSenha;
window.toggleConfirma = toggleConfirma;
});