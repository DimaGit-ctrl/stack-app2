 document.addEventListener('DOMContentLoaded', function() {
    // Элементы DOM
    const stackForm = document.getElementById('stackForm');
    const itemValueInput = document.getElementById('itemValue');
    const stackTableBody = document.getElementById('stackTableBody');
    const stackVisualization = document.getElementById('stackVisualization');
    const stackSize = document.getElementById('stackSize');
    const popBtn = document.getElementById('popBtn');
    const clearBtn = document.getElementById('clearBtn');
    const messageModal = document.getElementById('messageModal');
    const modalMessage = document.getElementById('modalMessage');
    const closeModal = document.querySelector('.close-modal');
    
    // Загрузка данных стека при загрузке страницы
    loadStackData();
    
    // Обработка отправки формы добавления элемента
    stackForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const value = itemValueInput.value.trim();
        
        if (value) {
            addToStack(value);
            itemValueInput.value = '';
        } else {
            showMessage('Пожалуйста, введите значение элемента', 'error');
        }
    });
    
    // Обработка извлечения элемента из стека
    popBtn.addEventListener('click', function() {
        popFromStack();
    });
    
    // Обработка очистки стека
    clearBtn.addEventListener('click', function() {
        if (confirm('Вы уверены, что хотите очистить весь стек? Это действие невозможно отменить.')) {
            clearStack();
        }
    });
    
    // Закрытие модального окна
    closeModal.addEventListener('click', function() {
        messageModal.style.display = 'none';
    });
    
    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(e) {
        if (e.target === messageModal) {
            messageModal.style.display = 'none';
        }
    });
    
    // Функция загрузки данных стека
    function loadStackData() {
        fetch('api.php?action=get')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderStackTable(data.items);
                    renderStackVisualization(data.items);
                    updateStackSize(data.items.length);
                } else {
                    showMessage('Ошибка загрузки данных: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                showMessage('Ошибка соединения с сервером', 'error');
            });
    }
    
    // Функция добавления элемента в стек
    function addToStack(value) {
        const formData = new FormData();
        formData.append('action', 'push');
        formData.append('value', value);
        
        fetch('api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(`Элемент "${value}" успешно добавлен в стек!`, 'success');
                loadStackData();
            } else {
                showMessage('Ошибка при добавлении элемента: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            showMessage('Ошибка соединения с сервером', 'error');
        });
    }
    
    // Функция извлечения элемента из стека
    function popFromStack() {
        fetch('api.php?action=pop', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.value) {
                    showMessage(`Извлечен элемент: "${data.value}"`, 'success');
                } else {
                    showMessage('Стек пуст, нечего извлекать', 'error');
                }
                loadStackData();
            } else {
                showMessage('Ошибка при извлечении элемента: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            showMessage('Ошибка соединения с сервером', 'error');
        });
    }
    
    // Функция очистки стека
    function clearStack() {
        fetch('api.php?action=clear', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage('Стек успешно очищен', 'success');
                loadStackData();
            } else {
                showMessage('Ошибка при очистке стека: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            showMessage('Ошибка соединения с сервером', 'error');
        });
    }
    
    // Функция отображения таблицы стека
    function renderStackTable(items) {
        if (items.length === 0) {
            stackTableBody.innerHTML = `
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px;">
                        <i class="fas fa-box-open" style="font-size: 2rem; color: #95a5a6; margin-bottom: 10px; display: block;"></i>
                        Стек пуст. Добавьте первый элемент!
                    </td>
                </tr>
            `;
            return;
        }
        
        let tableHTML = '';
        items.forEach((item, index) => {
            const position = items.length - index; // Обратный порядок для отображения
            const date = new Date(item.created_at).toLocaleString('ru-RU');
            
            tableHTML += `
                <tr>
                    <td>${position}</td>
                    <td><strong>${escapeHtml(item.value)}</strong></td>
                    <td>${date}</td>
                    <td>
                        <button class="action-btn btn-danger" onclick="deleteItem(${item.id})">
                            <i class="fas fa-trash"></i> Удалить
                        </button>
                    </td>
                </tr>
            `;
        });
        
        stackTableBody.innerHTML = tableHTML;
    }
    
    // Функция отображения визуализации стека
    function renderStackVisualization(items) {
        if (items.length === 0) {
            stackVisualization.innerHTML = `
                <div class="empty-stack">
                    <i class="fas fa-box-open"></i>
                    <p>Стек пуст. Добавьте первый элемент!</p>
                </div>
            `;
            return;
        }
        
        let visualizationHTML = '';
        // Отображаем элементы в обратном порядке для визуализации стека
        [...items].reverse().forEach((item, index) => {
            const isTop = index === 0; // Первый элемент в обратном порядке - вершина стека
            
            visualizationHTML += `
                <div class="stack-item" style="${isTop ? 'background: linear-gradient(to right, #e74c3c, #f39c12); border: 2px solid #c0392b;' : ''}">
                    ${isTop ? '<i class="fas fa-crown"></i> ' : ''}${escapeHtml(item.value)}
                    ${isTop ? ' <span style="font-size: 0.9rem; opacity: 0.9;">(Вершина)</span>' : ''}
                </div>
            `;
        });
        
        stackVisualization.innerHTML = visualizationHTML;
    }
    
    // Функция обновления счетчика элементов
    function updateStackSize(size) {
        stackSize.textContent = `Элементов: ${size}`;
    }
    
    // Функция показа сообщения
    function showMessage(message, type) {
        modalMessage.innerHTML = `<div class="${type}"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}</div>`;
        messageModal.style.display = 'block';
    }
    
    // Функция экранирования HTML (защита от XSS)
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Глобальная функция для удаления элемента (вызывается из onclick)
    window.deleteItem = function(id) {
        if (confirm('Вы уверены, что хотите удалить этот элемент из стека?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Элемент успешно удален', 'success');
                    loadStackData();
                } else {
                    showMessage('Ошибка при удалении элемента: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                showMessage('Ошибка соединения с сервером', 'error');
            });
        }
    };
});