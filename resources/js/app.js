import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();
let itemIndex = 0;
document.addEventListener("DOMContentLoaded", function () {
    const addButton = document.getElementById("addItem");
    if (!addButton) {
        console.log("[ERROR] Add item button not found");
        return;
    }

    addButton.addEventListener("click", function () {
        console.log("[ADD ITEM] Adding row…");

        const row = `
<tr class="border-b">

    <td><input name="items[${itemIndex}][item_name]" class="bg-[#fef7e9] border rounded-lg w-full px-2 py-1" required></td>
<td>
    <input 
        name="items[${itemIndex}][description]" 
        class="desc-input border rounded-lg w-40 px-2 py-1 open-desc-modal"
        readonly
        placeholder="Click to edit..."
        data-index="${itemIndex}"
    >
</td>

    <td><input type="number" step="0.01" name="items[${itemIndex}][width_cm]" class="bg-[#fef7e9] border rounded-lg w-20 px-2 py-1"></td>
    <td><input type="number" step="0.01" name="items[${itemIndex}][height_cm]" class="bg-[#fef7e9] border rounded-lg w-20 px-2 py-1"></td>
    <td><input type="number" step="0.01" name="items[${itemIndex}][depth_cm]" class="bg-[#fef7e9] border rounded-lg w-20 px-2 py-1"></td>

    <td><input type="number" name="items[${itemIndex}][qty]" class="bg-[#fef7e9] qty border rounded-lg w-20 px-2 py-1" value="1"></td>
    <td><input type="number" step="0.01" name="items[${itemIndex}][unit_price]" class="bg-[#fef7e9] price border rounded-lg w-24 px-2 py-1"></td>

    <td><input readonly name="items[${itemIndex}][total_price]" class="bg-[#fef7e9] total border rounded-lg bg-gray-100 w-24 px-2 py-1"></td>

    <td><input name="items[${itemIndex}][color]" class="bg-[#fef7e9] border rounded-lg w-24 px-2 py-1"></td>
    <td><input name="items[${itemIndex}][material]" class="bg-[#fef7e9] border rounded-lg w-24 px-2 py-1"></td>

    <td>
        <button type="button" class="remove bg-red-600 text-white px-2 py-1 rounded-lg">X</button>
    </td>

</tr>

`;

        itemIndex++;

        document
            .querySelector("#itemsTable tbody")
            .insertAdjacentHTML("beforeend", row);
    });

    // Auto calc totals
    document.addEventListener("input", function (e) {
        if (
            e.target.classList.contains("qty") ||
            e.target.classList.contains("price")
        ) {
            let tr = e.target.closest("tr");
            let qty = tr.querySelector(".qty").value || 1;
            let price = tr.querySelector(".price").value || 0;
            tr.querySelector(".total").value = qty * price;
        }
    });

    // Remove rows
    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove")) {
            e.target.closest("tr").remove();
        }
    });
});
let currentDescInput = null;

document.addEventListener("click", function (e) {
    if (e.target.classList.contains("open-desc-modal")) {
        currentDescInput = e.target;

        // Load current value into textarea
        document.getElementById("descModalTextarea").value =
            currentDescInput.value;

        // Show modal
        document.getElementById("descModal").classList.remove("hidden");
    }
});

document.getElementById("descCancel").onclick = function () {
    document.getElementById("descModal").classList.add("hidden");
};

document.getElementById("descSave").onclick = function () {
    if (currentDescInput) {
        currentDescInput.value =
            document.getElementById("descModalTextarea").value;
    }
    document.getElementById("descModal").classList.add("hidden");
};
