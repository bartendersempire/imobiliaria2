document.addEventListener("DOMContentLoaded", () => {

    const email = document.getElementById('email');
    const senha = document.getElementById('senha');
    const bot = document.getElementById('botaoentrar');
    const toast = document.getElementById("toast");

    const params = new URLSearchParams(window.location.search);
    const erro = params.get("erro");

    function verificarCampos() {
        if (email.value.trim() !== "" && senha.value.trim() !== "") {
            bot.disabled = false;
        } else {
            bot.disabled = true;
        }
    }

    email.addEventListener('input', verificarCampos);
    senha.addEventListener('input', verificarCampos);
function mostrarToast(msg) {
    toast.innerText = msg;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}



    if (erro === "login") {
    mostrarToast("Email ou senha incorretos");

    // remove ?erro=login da URL sem recarregar
    window.history.replaceState({}, document.title, window.location.pathname);
}

});
