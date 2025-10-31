// Funcionalidades JavaScript para interatividade

document.addEventListener('DOMContentLoaded', function() {
    // Referências aos elementos
    const btnNovaSessao = document.getElementById('btnNovaSessao');
    const inputBusca = document.getElementById('inputBusca');
    const btnFiltro = document.getElementById('btnFiltro');
    const selectFiltro = document.getElementById('selectFiltro');
    const modalNovaSessao = document.getElementById('modalNovaSessao');
    const modalEditarSessao = document.getElementById('modalEditarSessao');
    const btnFecharModal = document.getElementById('btnFecharModal');
    const btnFecharModalEditar = document.getElementById('btnFecharModalEditar');
    const btnCancelar = document.getElementById('btnCancelar');
    const btnCancelarEditar = document.getElementById('btnCancelarEditar');
    const formNovaSessao = document.getElementById('formNovaSessao');
    const formEditarSessao = document.getElementById('formEditarSessao');
    const eventoMenus = document.querySelectorAll('.evento-menu');
    const dropdownItems = document.querySelectorAll('.dropdown-item');

    // Abrir modal de nova sessão
    if (btnNovaSessao) {
        btnNovaSessao.addEventListener('click', function() {
            if (modalNovaSessao) {
                modalNovaSessao.style.display = 'flex';
                formNovaSessao.reset();
                // Resetar data para hoje
                document.getElementById('data_evento').value = new Date().toISOString().split('T')[0];
            }
        });
    }

    // Fechar modal
    const fecharModal = function() {
        if (modalNovaSessao) {
            modalNovaSessao.style.display = 'none';
        }
    };

    const fecharModalEditar = function() {
        if (modalEditarSessao) {
            modalEditarSessao.style.display = 'none';
        }
    };

    if (btnFecharModal) {
        btnFecharModal.addEventListener('click', fecharModal);
    }

    if (btnFecharModalEditar) {
        btnFecharModalEditar.addEventListener('click', fecharModalEditar);
    }

    if (btnCancelar) {
        btnCancelar.addEventListener('click', fecharModal);
    }

    if (btnCancelarEditar) {
        btnCancelarEditar.addEventListener('click', fecharModalEditar);
    }

    // Fechar modal ao clicar fora
    if (modalNovaSessao) {
        modalNovaSessao.addEventListener('click', function(e) {
            if (e.target === modalNovaSessao) {
                fecharModal();
            }
        });
    }

    if (modalEditarSessao) {
        modalEditarSessao.addEventListener('click', function(e) {
            if (e.target === modalEditarSessao) {
                fecharModalEditar();
            }
        });
    }

    // Submeter formulário de nova sessão
    if (formNovaSessao) {
        formNovaSessao.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(formNovaSessao);
            formData.append('action', 'cadastrar_evento');
            
            // Desabilitar botão de submit
            const submitBtn = formNovaSessao.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Salvando...';
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Sessão cadastrada com sucesso!');
                    fecharModal();
                    // Recarregar a página para mostrar o novo evento
                    window.location.reload();
                } else {
                    alert('Erro ao cadastrar sessão: ' + (data.message || 'Erro desconhecido'));
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao comunicar com o servidor. Tente novamente.');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }

    // Submeter formulário de edição
    if (formEditarSessao) {
        formEditarSessao.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(formEditarSessao);
            formData.append('action', 'editar_evento');
            
            // Desabilitar botão de submit
            const submitBtn = formEditarSessao.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Atualizando...';
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Sessão atualizada com sucesso!');
                    fecharModalEditar();
                    // Recarregar a página para mostrar as alterações
                    window.location.reload();
                } else {
                    alert('Erro ao atualizar sessão: ' + (data.message || 'Erro desconhecido'));
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao comunicar com o servidor. Tente novamente.');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }

    // Função para aplicar busca e filtro
    function aplicarBuscaEFiltro() {
        const busca = inputBusca ? inputBusca.value.trim() : '';
        const tipo = selectFiltro ? selectFiltro.value : '';
        
        // Construir URL com parâmetros
        const params = new URLSearchParams();
        if (busca) {
            params.append('busca', busca);
        }
        if (tipo) {
            params.append('tipo', tipo);
        }
        
        // Redirecionar com os parâmetros
        const url = params.toString() ? window.location.pathname + '?' + params.toString() : window.location.pathname;
        window.location.href = url;
    }

    // Enter no campo de busca
    if (inputBusca) {
        inputBusca.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                aplicarBuscaEFiltro();
            }
        });
        
        // Buscar ao perder o foco (opcional)
        inputBusca.addEventListener('blur', function() {
            aplicarBuscaEFiltro();
        });
    }

    // Botão de filtro - mostra/esconde o select
    if (btnFiltro && selectFiltro) {
        btnFiltro.addEventListener('click', function(e) {
            e.stopPropagation();
            
            if (selectFiltro.style.display === 'none' || !selectFiltro.style.display) {
                selectFiltro.style.display = 'block';
                const rect = btnFiltro.getBoundingClientRect();
                selectFiltro.style.position = 'absolute';
                selectFiltro.style.top = (rect.bottom + 10) + 'px';
                selectFiltro.style.left = rect.left + 'px';
                selectFiltro.style.zIndex = '1000';
            } else {
                selectFiltro.style.display = 'none';
            }
        });
    }

    // Mudança no filtro
    if (selectFiltro) {
        selectFiltro.addEventListener('change', function() {
            aplicarBuscaEFiltro();
            selectFiltro.style.display = 'none';
        });
    }

    // Fechar dropdown de filtro ao clicar fora
    document.addEventListener('click', function(e) {
        if (selectFiltro && btnFiltro && 
            !selectFiltro.contains(e.target) && 
            !btnFiltro.contains(e.target) &&
            selectFiltro.style.display === 'block') {
            selectFiltro.style.display = 'none';
        }
    });

    // Menu de opções dos cards - mostrar/esconder dropdown
    eventoMenus.forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.parentElement.querySelector('.evento-dropdown');
            
            // Fechar todos os outros dropdowns
            document.querySelectorAll('.evento-dropdown').forEach(d => {
                if (d !== dropdown) {
                    d.classList.remove('show');
                }
            });
            
            // Toggle do dropdown atual
            if (dropdown) {
                dropdown.classList.toggle('show');
            }
        });
    });

    // Fechar dropdowns ao clicar fora
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.evento-menu-wrapper')) {
            document.querySelectorAll('.evento-dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });

    // Ações do dropdown
    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.getAttribute('data-action');
            const eventoId = this.getAttribute('data-event-id');
            
            if (action === 'editar') {
                editarEvento(eventoId);
            } else if (action === 'excluir') {
                excluirEvento(eventoId);
            } else if (action === 'visualizar') {
                visualizarEvento(eventoId);
            }
            
            // Fechar o dropdown
            this.closest('.evento-dropdown').classList.remove('show');
        });
    });

    // Função para editar evento
    function editarEvento(eventoId) {
        fetch(`api.php?action=buscar_evento&id=${eventoId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.evento) {
                    const evento = data.evento;
                    
                    // Preencher o formulário de edição
                    document.getElementById('evento_id_editar').value = evento.id;
                    document.getElementById('tipo_editar').value = evento.tipo;
                    document.getElementById('paciente_id_editar').value = evento.paciente_id;
                    document.getElementById('sala_id_editar').value = evento.sala_id;
                    
                    // Converter data do formato YYYY-MM-DD
                    const dataEvento = evento.data_evento;
                    document.getElementById('data_evento_editar').value = dataEvento;
                    
                    // Converter horário do formato HH:MM:SS para HH:MM
                    const horario = evento.horario.substring(0, 5);
                    document.getElementById('horario_editar').value = horario;
                    
                    document.getElementById('observacoes_editar').value = evento.observacoes || '';
                    
                    // Abrir modal de edição
                    if (modalEditarSessao) {
                        modalEditarSessao.style.display = 'flex';
                    }
                } else {
                    alert('Erro ao carregar dados do evento.');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao buscar dados do evento.');
            });
    }

    // Função para excluir evento
    function excluirEvento(eventoId) {
        if (!confirm('Tem certeza que deseja excluir este evento?')) {
            return;
        }
        
        const formData = new FormData();
        formData.append('action', 'excluir_evento');
        formData.append('evento_id', eventoId);
        
        fetch('api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Evento excluído com sucesso!');
                window.location.reload();
            } else {
                alert('Erro ao excluir evento: ' + (data.message || 'Erro desconhecido'));
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao comunicar com o servidor.');
        });
    }

    // Função para visualizar evento
    function visualizarEvento(eventoId) {
        fetch(`api.php?action=buscar_evento&id=${eventoId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.evento) {
                    const evento = data.evento;
                    const tipoFormatado = {
                        'atendimento': 'Atendimento',
                        'supervisao': 'Supervisão',
                        'reuniao': 'Reunião'
                    }[evento.tipo] || evento.tipo;
                    
                    const horarioFormatado = evento.horario.substring(0, 5);
                    
                    const detalhes = `
                        Tipo: ${tipoFormatado}
                        Data: ${evento.data_evento}
                        Horário: ${horarioFormatado}
                        Paciente: ${evento.paciente_nome}
                        Sala: ${evento.sala_nome}
                        ${evento.observacoes ? 'Observações: ' + evento.observacoes : ''}
                        Status: ${evento.status}
                    `;
                    
                    alert(detalhes);
                } else {
                    alert('Erro ao carregar dados do evento.');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao buscar dados do evento.');
            });
    }

    // Adicionar efeito de hover suave nos cards
    const cards = document.querySelectorAll('.evento-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});