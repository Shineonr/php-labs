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
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "calc_cost.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);

                        if (data.error) {
                            costInput.value = data.error; 
                        } else {
                            costInput.value = data.totalCost + " рублей" ?? "Ошибка расчета";
                        }
                    } catch (e) {
                        costInput.value = "Ошибка " + e;
                    }
                }
            };
    
            xhr.send(`material=${material}&density=${density}&meters=${meters}`);
        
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
