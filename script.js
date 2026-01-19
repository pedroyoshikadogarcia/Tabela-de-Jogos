function validarFormulario() {
    let titulo = document.getElementById('titulo').value;
    let nota = document.getElementById('nota').value;

    if (titulo.length < 3) {
        alert("O título precisa ter pelo menos 3 letras!");
        return false;
    }

    if (nota > 10 || nota < 0) {
        alert("A nota deve ser entre 0 e 10");
        return false;
    }
    return true;
}

function spawnGhost() {
    const div = document.createElement('div');
    div.classList.add('easter-egg-ghost');
    div.innerHTML = '<img src="https://media.tenor.com/fKtg-FhX8Q0AAAAi/ghost-pixel.gif" style="width: 80px;">';
    
    div.style.left = (Math.random() * 90) + 'vw';
    div.style.bottom = '20px';
    
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}

let bordas = [0, 1, 2, 3];
let indiceAtual = 0;

function shuffle(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}

shuffle(bordas);

function loopPacman() {
    const div = document.createElement('div');
    div.classList.add('easter-egg-pacman');
    const urlPacman = "https://media.tenor.com/Dos40g8CHOUAAAAi/pac-man-fortnite.gif";
    
    const side = bordas[indiceAtual];
    const duration = 5000; 

    if (side === 0) {
        div.innerHTML = `<img src="${urlPacman}" alt="Pacman">`;
        div.classList.add('face-right');
        div.style.animation = `runBottom ${duration}ms linear forwards`;
    } else if (side === 1) {
        div.innerHTML = `<img src="${urlPacman}" alt="Pacman">`;
        div.classList.add('face-left');
        div.style.animation = `runTop ${duration}ms linear forwards`;
    } else if (side === 2) {
        div.innerHTML = `<img src="${urlPacman}" alt="Pacman">`;
        div.classList.add('face-down');
        div.style.animation = `runLeft ${duration}ms linear forwards`;
    } else {
        div.innerHTML = `<img src="${urlPacman}" alt="Pacman">`;
        div.classList.add('face-up');
        div.style.animation = `runRight ${duration}ms linear forwards`;
    }

    document.body.appendChild(div);

    indiceAtual++;
    if (indiceAtual >= bordas.length) {
        indiceAtual = 0;
        shuffle(bordas);
    }

    setTimeout(() => {
        div.remove();
        loopPacman();
    }, duration);
}

loopPacman();

setInterval(() => {
    if (Math.random() < 0.3) spawnGhost();
}, 5000);