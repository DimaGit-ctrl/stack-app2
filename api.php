 <?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Настройки подключения к базе данных
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stack_db";

// Создание подключения
$conn = new mysqli($servername, $username, $password, $dbname);

// Проверка подключения
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Ошибка подключения к базе данных: ' . $conn->connect_error]));
}

// Установка кодировки UTF-8
$conn->set_charset("utf8");

// Определение действия
$action = $_REQUEST['action'] ?? '';

// Обработка действий
switch ($action) {
    case 'get':
        getStackItems($conn);
        break;
    case 'push':
        pushToStack($conn);
        break;
    case 'pop':
        popFromStack($conn);
        break;
    case 'delete':
        deleteItem($conn);
        break;
    case 'clear':
        clearStack($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
        break;
}

// Функция получения всех элементов стека
function getStackItems($conn) {
    // Получаем элементы в порядке LIFO (последний добавленный - первый)
    $sql = "SELECT * FROM stack_items ORDER BY position DESC, id DESC";
    $result = $conn->query($sql);
    
    $items = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'items' => $items]);
}

// Функция добавления элемента в стек
function pushToStack($conn) {
    $value = $_POST['value'] ?? '';
    
    if (empty($value)) {
        echo json_encode(['success' => false, 'message' => 'Значение элемента не может быть пустым']);
        return;
    }
    
    // Экранируем специальные символы
    $value = $conn->real_escape_string($value);
    
    // Получаем максимальную позицию для определения новой
    $result = $conn->query("SELECT MAX(position) as max_pos FROM stack_items");
    $row = $result->fetch_assoc();
    $newPosition = ($row['max_pos'] ?? 0) + 1;
    
    // Вставляем новый элемент
    $sql = "INSERT INTO stack_items (value, position) VALUES ('$value', $newPosition)";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Элемент успешно добавлен']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка при добавлении элемента: ' . $conn->error]);
    }
}

// Функция извлечения элемента из стека (последний добавленный)
function popFromStack($conn) {
    // Находим элемент с максимальной позицией (последний добавленный)
    $result = $conn->query("SELECT * FROM stack_items ORDER BY position DESC LIMIT 1");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $value = $row['value'];
        
        // Удаляем элемент
        $conn->query("DELETE FROM stack_items WHERE id = $id");
        
        echo json_encode(['success' => true, 'value' => $value, 'message' => 'Элемент извлечен']);
    } else {
        echo json_encode(['success' => true, 'value' => null, 'message' => 'Стек пуст']);
    }
}

// Функция удаления элемента по ID
function deleteItem($conn) {
    $id = $_POST['id'] ?? 0;
    
    if (empty($id) || !is_numeric($id)) {
        echo json_encode(['success' => false, 'message' => 'Неверный идентификатор элемента']);
        return;
    }
    
    $id = intval($id);
    
    // Удаляем элемент
    $sql = "DELETE FROM stack_items WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Элемент успешно удален']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка при удалении элемента: ' . $conn->error]);
    }
}

// Функция очистки стека
function clearStack($conn) {
    $sql = "TRUNCATE TABLE stack_items";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Стек успешно очищен']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка при очистке стека: ' . $conn->error]);
    }
}

// Закрытие соединения
$conn->close();
?>