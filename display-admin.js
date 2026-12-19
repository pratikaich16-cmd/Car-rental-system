
const searchForm = document.getElementById("adminSearchForm");
const searchInput = document.getElementById("adminSearchInput");
const tableBody = document.getElementById("adminTableBody");

let searchTimer;

function searchAdmins() {

    let keyword = searchInput.value.trim();

    let xhttp = new XMLHttpRequest();

    xhttp.open(
        "GET",
        "display-admins.php?ajax=1&keyword=" + encodeURIComponent(keyword),
        true
    );

    xhttp.onreadystatechange = function() {

        if (xhttp.readyState === 4) {

            if (xhttp.status === 200) {

                try {

                    let data = JSON.parse(xhttp.responseText);

                    tableBody.innerHTML = "";

                    if (data.success && data.admins.length > 0) {

                        data.admins.forEach(function(admin) {

                            let row = document.createElement("tr");

                            let values = [
                                admin.id,
                                admin.fullname,
                                admin.email,
                                admin.phone,
                                admin.address,
                                admin.adminid,
                                admin.department,
                                admin.position,
                                admin.username
                            ];

                            values.forEach(function(value) {

                                let cell = document.createElement("td");
                                cell.textContent = value;
                                row.appendChild(cell);

                            });

                            let actionCell = document.createElement("td");
                            let actionDiv = document.createElement("div");

                            actionDiv.className = "action-buttons";

                        
                            let editLink = document.createElement("a");

                            editLink.href = "display-admins.php?edit=" +
                                            encodeURIComponent(admin.id);

                            editLink.className = "edit-button";
                            editLink.textContent = "Edit";

                            actionDiv.appendChild(editLink);

                            
                            let deleteForm = document.createElement("form");

                            deleteForm.method = "POST";
                            deleteForm.action = "display-admins.php";

                            deleteForm.addEventListener("submit", function(event) {

                                if (!confirm("Are you sure you want to delete this admin?")) {
                                    event.preventDefault();
                                }

                            });

                            let hiddenInput = document.createElement("input");

                            hiddenInput.type = "hidden";
                            hiddenInput.name = "id";
                            hiddenInput.value = admin.id;

                            let deleteButton = document.createElement("button");

                            deleteButton.type = "submit";
                            deleteButton.name = "delete_admin";
                            deleteButton.className = "delete-button";
                            deleteButton.textContent = "Delete";

                            deleteForm.appendChild(hiddenInput);
                            deleteForm.appendChild(deleteButton);

                            actionDiv.appendChild(deleteForm);

                            actionCell.appendChild(actionDiv);
                            row.appendChild(actionCell);

                            tableBody.appendChild(row);

                        });

                    } else {

                        let row = document.createElement("tr");
                        let cell = document.createElement("td");

                        cell.colSpan = 10;
                        cell.className = "no-result";
                        cell.textContent = "No admin records found.";

                        row.appendChild(cell);
                        tableBody.appendChild(row);

                    }

                } catch (error) {

                    console.log("JSON Error:", error);
                    console.log("Server response:", xhttp.responseText);

                }

            } else {

                console.log("HTTP Error:", xhttp.status);

            }
        }
    };

    xhttp.send();
}



searchInput.addEventListener("input", function() {

    clearTimeout(searchTimer);

    searchTimer = setTimeout(function() {
        searchAdmins();
    }, 300);

});



searchForm.addEventListener("submit", function(event) {

    event.preventDefault();

    clearTimeout(searchTimer);

    searchAdmins();

});
