document.addEventListener('DOMContentLoaded', () => {
    const addForms = document.querySelectorAll('.add-form');

    addForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Отменяем перезагрузку страницы

            const button = form.querySelector('button');
            const originalText = button.innerText;
            
            // Меняем текст и цвет кнопки при клике
            button.innerText = 'Добавлено ✓';
            button.style.backgroundColor = '#5cb85c'; // Зеленый
            button.style.color = '#fff';
            button.style.borderColor = '#5cb85c';

            // Отправляем данные через AJAX
            const formData = new FormData(form);
            
            fetch('add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Обновляем цифру в корзине
                    const cartBadge = document.querySelector('.cart-count');
                    if (cartBadge) {
                        cartBadge.innerText = data.cart_count;
                        // Добавляем анимацию пульсации
                        cartBadge.style.animation = 'none';
                        cartBadge.offsetHeight; // Триггер рефлоу
                        cartBadge.style.animation = 'cartPulse 0.5s ease-in-out';
                    }

                    // Показываем всплывающее уведомление (Toast)
                    showToast('Автомобиль добавлен в предзаказ');

                    // Возвращаем кнопку обратно через 1.5 секунды
                    setTimeout(() => {
                        button.innerText = originalText;
                        button.style.backgroundColor = ''; 
                        button.style.color = '';
                        button.style.borderColor = '';
                    }, 1500);
                } else {
                    showToast(data.message || 'Ошибка добавления', true);
                    button.innerText = originalText;
                    button.style.backgroundColor = '';
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                button.innerText = originalText;
                button.style.backgroundColor = '';
            });
        });
    });

    // Функция для показа уведомления
    function showToast(message, isError = false) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'toast';
        if (isError) {
            toast.style.backgroundColor = '#d9534f';
        }
        
        toast.innerHTML = `<span class="toast-icon" style="color: ${isError ? '#fff' : '#5cb85c'}">${isError ? '✕' : '✓'}</span> ${message}`;
        
        container.appendChild(toast);

        // Удаляем элемент из DOM после окончания анимации (3 секунды)
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});