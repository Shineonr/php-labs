document.addEventListener("DOMContentLoaded", function () {
    const materialSelect = document.getElementById("material_type");
    const densitySelect = document.getElementById("density");
    const metersInput = document.getElementById("meters");
    const costInput = document.getElementById("material_cost");

    function updateDensityOptions() {
        const materialDensity = {
            "polypropylene": [42, 60, 150],
            "polyethylene": [0.08, 0.25, 0.55],
            "polycarbonate": [4, 6, 8, 10, 25]
        };

        const selectedMaterial = materialSelect.value;
        const densities = materialDensity[selectedMaterial] ?? [];

        densitySelect.innerHTML = "<option value=''>Сначала выберите материал</option>";

        densities.forEach(density => {
            let option = document.createElement("option");
            option.value = density;
            option.textContent = density;
            densitySelect.appendChild(option);
        });
    }

    function calculateCost() {
        const material = materialSelect.value;
        const density = densitySelect.value;
        const meters = metersInput.value;
    
        if (material && density && meters.trim() !== "") {
            fetch("calc_cost.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `material=${material}&density=${density}&meters=${meters}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    costInput.value = data.error;
                } else {
                    costInput.value = data.totalCost + " рублей" ?? "Ошибка расчета";
                }
            })
            .catch(error => {
                costInput.value = "Ошибка запроса: " + error;
            });
        } else {
            costInput.value = "«Стоимость 1 м» Х «Количество (в метрах)».";
        }
    }
    
    
    

    materialSelect.addEventListener("change", () => {
        updateDensityOptions();
        calculateCost();
    });

    densitySelect.addEventListener("change", calculateCost);
    metersInput.addEventListener("input", calculateCost);

    updateDensityOptions(); 
});
