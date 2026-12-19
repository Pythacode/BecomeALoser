const code = document.getElementById('code-migrations')
const button = document.getElementById('migrations-button')

async function updateUsername() {
    usernameInput.disabled = true
    usernameInput.classList.add('wait')
    try {
        const response = await fetch('/account/updateData.php', {
            method: 'UPDATE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type : 'username', username : usernameInput.value })
        });

        const data = await response.json();
        
        if (!response.ok) {
            notif('error', 'Erreur', data.error)
        } else {
            notif('succes', 'Succès', data.message)
        }

        usernameInput.value = data.username
        usernameInput.disabled = false
        usernameInput.classList.remove('wait')

    } catch (err) {
        console.error(err);
    }
}

function migrate() {
    button.disabled = true
    button.classList.add('wait')
    const source = new EventSource('/migrate.php');
    code.innerHTML = '';

    source.onmessage = (e) => {
        const line = document.createElement('div');
        line.textContent = e.data;
        if (e.data.startsWith('[ERROR]')) line.style.color = 'red';
        code.appendChild(line);
    };
    
    source.onerror = () => {
        source.close();
        button.disabled = false
        button.classList.remove('wait')
    };
}