document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".edit-btn").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let cells = row.querySelectorAll("td[contenteditable]");
            cells.forEach(cell => cell.contentEditable = "true"); // делаем все ячейки редактируемыми 
            row.classList.add("edit-mode");
            row.querySelector(".save-btn").style.display = "inline-block";
            this.style.display = "none"; // кнопку редактировать делаем невидимой
        });
    });

    document.querySelectorAll(".save-btn").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let code = row.getAttribute("data-code");

            let title = row.children[1].innerText.trim();
            let year = row.children[2].innerText.trim();
            let genre = row.children[3].innerText.trim().split("\n").map(item => item.trim());
            let director = row.children[4].innerText.trim().split("\n").map(item => item.trim());
            let screenwriter = row.children[5].innerText.trim().split("\n").map(item => item.trim());
            let actor = row.children[6].innerText.trim().split("\n").map(item => item.trim());

            let sessions = row.children[7].innerText.trim().split("\n").map(item => item.trim()).filter(item => item);
            
            let rentalStartDate = row.children[8].innerText.trim().split("по")[0].trim(); 
            let rentalEndDate = row.children[8].innerText.trim().split("по")[1].trim();    

            let halls = row.children[9].innerText.trim().split("\n").map(item => item.trim()).filter(item => item);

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
                    location.reload();  //обновить страницу
                } else {
                    alert(responseData.message);  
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
                    body: JSON.stringify({ action: "delete", code: Number(code) }),  
                    headers: { 
                        "Content-Type": "application/json"  
                    }
                })
                .then(response => response.json())  
                .then(data => {
                    alert(data.message);  
                    if (data.success) {
                        row.remove();  // удаляем запись о фильме из таблицы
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
