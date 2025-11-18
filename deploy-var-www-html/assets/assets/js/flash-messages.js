/**
 * Sistema de Flash Messages - Cliente
 * Exibe mensagens armazenadas via POST/SESSION
 */

// Função para exibir mensagens flash do servidor
function displayFlashMessages() {
    // Verificar se existe elemento com mensagens flash
    const flashContainer = document.getElementById('flash-messages-data');

    if (flashContainer) {
        try {
            const messages = JSON.parse(flashContainer.textContent);

            // Exibir cada mensagem
            Object.keys(messages).forEach(type => {
                const message = messages[type];

                // Mapear tipo para Bootstrap
                let bootstrapType = type;
                if (type === 'error') {
                    bootstrapType = 'danger';
                }

                // Exibir toast
                if (typeof ESICApp !== 'undefined' && ESICApp.showToast) {
                    ESICApp.showToast(message, bootstrapType);
                }
            });

            // Remover elemento após exibir
            flashContainer.remove();

        } catch (e) {
            console.error('Erro ao processar mensagens flash:', e);
        }
    }
}

// Executar quando DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', displayFlashMessages);
} else {
    displayFlashMessages();
}

/**
 * Função auxiliar para enviar formulários com mensagens via POST
 * @param {string} url URL de destino
 * @param {object} data Dados a enviar
 * @param {string} method Método HTTP (POST, GET, etc)
 */
async function submitFormWithFlash(url, data, method = 'POST') {
    const formData = new FormData();

    // Adicionar dados ao FormData
    Object.keys(data).forEach(key => {
        formData.append(key, data[key]);
    });

    try {
        const response = await fetch(url, {
            method: method,
            body: formData
        });

        // Recarregar página para mostrar mensagens flash
        if (response.ok) {
            window.location.reload();
        } else {
            throw new Error('Erro na requisição');
        }

    } catch (error) {
        console.error('Erro:', error);
        if (typeof ESICApp !== 'undefined' && ESICApp.showToast) {
            ESICApp.showToast('Erro ao processar requisição', 'danger');
        }
    }
}
