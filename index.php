 <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Приложение Стек (LIFO)</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-layer-group"></i> Приложение "Стек" (LIFO)</h1>
            <p class="subtitle">Добавляйте элементы в стек и управляйте ими по принципу "последний пришел - первый ушел"</p>
        </header>

        <div class="main-content">
            <div class="left-panel">
                <div class="card">
                    <h2><i class="fas fa-plus-circle"></i> Добавить элемент в стек</h2>
                    <form id="stackForm">
                        <div class="form-group">
                            <label for="itemValue"><i class="fas fa-pen"></i> Значение элемента:</label>
                            <input type="text" id="itemValue" name="value" required 
                                   placeholder="Введите текст или число" maxlength="255">
                        </div>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-upload"></i> Добавить в стек
                        </button>
                    </form>
                    
                    <div class="stack-info">
                        <h3><i class="fas fa-info-circle"></i> Как работает стек?</h3>
                        <p>Стек (LIFO) - это структура данных, где последний добавленный элемент извлекается первым.</p>
                        <p>Представьте себе стопку тарелок: вы кладете новую тарелку сверху и берете тоже сверху.</p>
                    </div>
                </div>
                
                <div class="card">
                    <h2><i class="fas fa-tasks"></i> Управление стеком</h2>
                    <div class="action-buttons">
                        <button id="popBtn" class="btn-danger">
                            <i class="fas fa-arrow-circle-up"></i> Извлечь верхний элемент (Pop)
                        </button>
                        <button id="clearBtn" class="btn-warning">
                            <i class="fas fa-trash-alt"></i> Очистить весь стек
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="right-panel">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-list"></i> Содержимое стека</h2>
                        <div class="stack-size" id="stackSize">Элементов: 0</div>
                    </div>
                    
                    <div class="visual-stack">
                        <div class="stack-base">Основание стека</div>
                        <div id="stackVisualization" class="stack-items">
                            <!-- Здесь будут отображаться элементы стека -->
                            <div class="empty-stack">
                                <i class="fas fa-box-open"></i>
                                <p>Стек пуст. Добавьте первый элемент!</p>
                            </div>
                        </div>
                        <div class="stack-top">Вершина стека (последний добавленный)</div>
                    </div>
                    
                    <div class="table-container">
                        <table id="stackTable">
                            <thead>
                                <tr>
                                    <th>Позиция</th>
                                    <th>Значение</th>
                                    <th>Дата добавления</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody id="stackTableBody">
                                <!-- Данные будут загружены через AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <footer>
            <p>Приложение "Стек" &copy; 2023 | Использует PHP, MySQL, JavaScript</p>
        </footer>
    </div>

    <!-- Модальное окно для сообщений -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="modalMessage"></div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>