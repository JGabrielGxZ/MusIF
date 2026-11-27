const door = document.querySelector(".bi-door-closed");

door.addEventListener('mouseenter', () => {
    door.classList.replace('bi-door-closed', 'bi-door-open');
});

door.addEventListener('mouseleave', () => {
    door.classList.replace('bi-door-open', 'bi-door-closed');
});
const btnNovo = document.querySelector("#btn-novo");
const formInstrumento = document.querySelector("#form-instrumento");

// O botão +Novo mostra e esconde o formulário de cadastro
if (btnNovo && formInstrumento) {
    btnNovo.addEventListener('click', () => {
        formInstrumento.classList.toggle('escondido-index-1');
    });
}
