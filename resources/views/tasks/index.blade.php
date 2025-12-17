<script>
// Шаг 1: Проверим базовую загрузку DOM
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== Шаг 1: DOM загружен ===');
    
    // Просто проверяем что мы вообще в правильном файле
    console.log('Мы в tasks/index.blade.php');
    
    // Проверяем самый базовый элемент - body
    console.log('Body exists:', document.body !== null);
    
    // Проверяем есть ли вообще какой-то контент
    console.log('Вся страница HTML (первые 500 символов):');
    console.log(document.documentElement.outerHTML.substring(0, 500));
    
    // Ищем элементы по ID
    const testElement = document.getElementById('addTaskForm');
    console.log('Элемент addTaskForm найден:', testElement !== null);
    
    // Если не найден, ищем вообще любой элемент с таким ID на странице
    if (!testElement) {
        console.log('Проверяем ВСЕ элементы с ID на странице:');
        const allElements = document.querySelectorAll('[id]');
        console.log('Всего элементов с ID:', allElements.length);
        allElements.forEach(el => {
            console.log('  -', el.id, ':', el.tagName);
        });
    }
});
</script>