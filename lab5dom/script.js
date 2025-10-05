document.addEventListener("DOMContentLoaded", function () {
    // Режим редактирования
    document.querySelectorAll(".edit-btn").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let cells = row.querySelectorAll("td[contenteditable]");
            cells.forEach(cell => cell.contentEditable = "true");
            row.classList.add("edit-mode");
            row.querySelector(".save-btn").style.display = "inline-block";
            this.style.display = "none";
        });
    });

    // Сохранение изменений
    document.querySelectorAll(".save-btn").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let code = row.getAttribute("data-code");

            // Получаем все данные через row.children
            let title = row.children[1].innerText.trim();
            let year = row.children[2].innerText.trim();
            let genre = row.children[3].innerText.trim().split("\n").map(item => item.trim());
            let director = row.children[4].innerText.trim().split("\n").map(item => item.trim());
            let screenwriter = row.children[5].innerText.trim().split("\n").map(item => item.trim());
            let actor = row.children[6].innerText.trim().split("\n").map(item => item.trim());

            // Сеансы (предположим, что сеансы находятся в 7-й колонке)
            let sessions = row.children[7].innerText.trim().split("\n").map(item => item.trim()).filter(item => item);

            // Период аренды (предположим, что он в 8-й колонке)
            let rentalStartDate = row.children[8].innerText.trim().split("по")[0].trim();  // Получаем только дату начала
            let rentalEndDate = row.children[8].innerText.trim().split("по")[1].trim();    // Получаем только дату окончания

            // Залы (предположим, что они тоже в 8-й колонке после даты аренды)
            let halls = row.children[9].innerText.trim().split("\n").map(item => item.trim()).filter(item => item);

            // Отправка данных на сервер
            fetch("actions.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    action: "edit",
                    code: code,
                    data: {
                        title: title,
                        year: year,
                        genre: genre,
                        director: director,
                        screenwriter: screenwriter,
                        actor: actor,
                        sessions: sessions,
                        rentalPeriod: {
                            startDate: rentalStartDate,
                            endDate: rentalEndDate
                        },
                        halls: halls
                    }
                })
            }).then(response => response.json()).then(responseData => {
                if (responseData.success) {
                    location.reload();  // Обновляем страницу после успешного редактирования
                } else {
                    alert(responseData.message);  // Сообщение об ошибке
                }
            });
        });
    });

    document.querySelectorAll(".delete-btn").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let code = row.getAttribute("data-code");
    
            if (confirm("Вы уверены, что хотите удалить фильм?")) {
                fetch("actions.php", {
                    method: "POST",
                    body: JSON.stringify({ action: "delete", code: Number(code) }),  // Передаем код как число
                    headers: { 
                        "Content-Type": "application/json"  // Заголовок для JSON
                    }
                })
                .then(response => response.json())  // Преобразуем ответ в JSON
                .then(data => {
                    alert(data.message);  // Выводим сообщение из ответа
                    if (data.success) {
                        row.remove();  // Удаляем строку из таблицы
                    }
                })
                .catch(error => {
                    console.error("Ошибка при удалении фильма:", error);
                    alert("Произошла ошибка при удалении фильма.");
                });
            }
        });
    });
    document.getElementById("addMovieForm").addEventListener("submit", function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const movieData = {
            action: "add",
            title: formData.get("title"),
            code: formData.get("code"),
            year: formData.get("year"),
            theater: formData.get("theater")
        };

        fetch("actions.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(movieData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Фильм успешно добавлен!");
                location.reload();
            } else {
                alert("Ошибка: " + data.message);
            }
        })
        .catch(error => {
            console.error("Ошибка:", error);
            alert("Произошла ошибка при добавлении фильма");
        });
    });

    
    
    

    
    
});
