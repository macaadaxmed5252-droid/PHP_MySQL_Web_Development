<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --paper: #f5f1e9;
            --surface: #fffdf8;
            --ink: #302820;
            --muted: #665646;
            --line: #dfd2be;
            --amber: #e9ad43;
            --accent: #92500b;
            --charcoal: #302820;
        }
        body { background: var(--paper); color: var(--ink); font-family: "Segoe UI", Arial, sans-serif; }
        .dashboard { max-width: 1200px; }
        .banner {
            background: var(--charcoal); color: #fff7e8; border-radius: 18px;
            border-bottom: 5px solid var(--amber); margin-bottom: 24px; overflow: hidden;
        }
        .university {
            display: flex; align-items: center; gap: 10px; padding: 16px 26px;
            border-bottom: 1px solid #5b4b38; color: #f4cc7e; font-weight: 700;
        }
        .university svg { width: 30px; height: 30px; flex-shrink: 0; }
        .banner-main { padding: 22px 26px 25px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
        .banner h1 { font-family: Georgia, "Times New Roman", serif; font-size: clamp(32px, 4.5vw, 48px); font-weight: 700; line-height: 1.1; margin: 0 0 7px; color: #fff7e8; }
        .banner p { color: #dfd1bd; margin: 0; }
        .student-details { display: flex; gap: 10px; flex-wrap: wrap; margin: 0; }
        .student-details div { border: 1px solid #6b5438; background: #3c3227; border-radius: 9px; padding: 8px 13px; }
        .student-details dt { color: #f4cc7e; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        .student-details dd { margin: 2px 0 0; color: #fff7e8; font-weight: 600; }
        .panel { border: 1px solid var(--line); border-radius: 15px; overflow: hidden; box-shadow: 0 5px 16px #4e382014; margin-bottom: 24px; background: var(--surface); }
        .panel-title { padding: 15px 22px; }
        .form-title { background: #f3dfb9; color: #593709; border-bottom: 1px solid #dfc697; }
        .list-title { background: #443529; color: #fff6e5; }
        .panel-title h2 { font-family: Georgia, "Times New Roman", serif; font-weight: 700; }
        .panel-body { padding: 22px; }
        .form-label { color: var(--ink); font-weight: 600; }
        .form-control, .form-select { background-color: #fffefa; color: var(--ink); border: 1px solid #cdbda6; border-radius: 8px; min-height: 43px; }
        .form-control::placeholder { color: #756858; }
        .form-control:focus, .form-select:focus { color: var(--ink); background-color: #fffefa; border-color: #ad711c; box-shadow: 0 0 0 .2rem #e9ad4340; }
        .btn { border-radius: 8px; font-weight: 600; --bs-btn-focus-shadow-rgb: 173, 113, 28; }
        .btn-primary {
            --bs-btn-bg: #92500b; --bs-btn-border-color: #92500b; --bs-btn-color: #fff9ed;
            --bs-btn-hover-bg: #713c08; --bs-btn-hover-border-color: #713c08;
            --bs-btn-active-bg: #613306; --bs-btn-active-border-color: #613306;
            --bs-btn-disabled-bg: #92500b; --bs-btn-disabled-border-color: #92500b;
        }
        .btn-outline-secondary {
            --bs-btn-color: #66513b; --bs-btn-border-color: #aa9271;
            --bs-btn-hover-bg: #efe3cf; --bs-btn-hover-color: #302820; --bs-btn-hover-border-color: #aa9271;
            --bs-btn-active-bg: #efe3cf; --bs-btn-active-color: #302820; --bs-btn-active-border-color: #aa9271;
        }
        .btn-warning {
            --bs-btn-bg: #efc572; --bs-btn-border-color: #d8a548; --bs-btn-color: #3f2b0e;
            --bs-btn-hover-bg: #e4b358; --bs-btn-hover-border-color: #c7963c; --bs-btn-hover-color: #30200c;
            --bs-btn-active-bg: #dca747; --bs-btn-active-color: #30200c;
        }
        .btn-danger {
            --bs-btn-bg: #a0412e; --bs-btn-border-color: #a0412e;
            --bs-btn-hover-bg: #7c3022; --bs-btn-hover-border-color: #7c3022;
            --bs-btn-active-bg: #68271c; --bs-btn-active-border-color: #68271c;
            --bs-btn-disabled-bg: #a0412e; --bs-btn-disabled-border-color: #a0412e;
        }
        .table {
            margin-bottom: 0; vertical-align: middle; --bs-table-color: #302820; --bs-table-bg: #fffdf8;
            --bs-table-border-color: #dfd2be; --bs-table-striped-color: #302820;
            --bs-table-striped-bg: #f5eee1; --bs-table-hover-color: #302820; --bs-table-hover-bg: #eee0c8;
        }
        .table thead th { --bs-table-bg: #ead8b8; color: #493518; font-size: 13px; white-space: nowrap; }
        .table td, .table th { padding: 13px 12px; }
        .stock { border-radius: 30px; padding: 5px 10px; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .available { background: #e8dbc1; color: #503917; }
        .low { background: #f5d991; color: #694407; }
        .out { background: #f2d2c8; color: #782f20; }
        .alert-success { background: #f2e4c7; color: #593709; border-color: #dfc697; }
        .alert-danger { background: #f6ddd4; color: #782f20; border-color: #e2b5a6; }
        .actions { white-space: nowrap; }
        @media (max-width: 576px) {
            .university, .banner-main, .panel-title, .panel-body { padding: 15px; }
            .student-details { gap: 6px; }
        }
        .icon-action { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 34px; padding: 6px; }
        .icon-action + .icon-action { margin-left: 6px; }
        .icon-action svg { width: 18px; height: 18px; }
        .icon-action:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }

</style>
</head>
<body>
<div class="container dashboard py-4">
            <!-- University and student details -->
    <header class="banner">
        <div class="university">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11 16 4l13 7H3ZM5 26h22M3 29h26M8 13v11m8-11v11m8-11v11"/>
            </svg>
            <span>Jamhuriya University of Science and Technology</span>
        </div>
        <div class="banner-main">
            <div>
                <h1>Manage Products</h1>
                <p>Manage product prices and stock.</p>
            </div>
            <dl class="student-details">
                <div><dt>Full Name</dt><dd>Muad Ahmed Hassan</dd></div>
                <div><dt>Student ID</dt><dd>C1230028</dd></div>
                <div><dt>Semester</dt><dd>7</dd></div>
            </dl>
        </div>
    </header>
    <!-- Product entry and editing form -->
    <section class="panel" id="formPanel">
        <div class="panel-title form-title"><h2 class="h5 mb-0" id="formTitle">Add Product</h2></div>
        <div class="panel-body">
            <div id="alertMessage" role="status" aria-live="polite"></div>
            <form id="productForm" novalidate>
                <input type="hidden" name="id" id="id">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="name" class="form-label">Product Name</label>
                        <input class="form-control" id="name" name="name" aria-describedby="nameError" maxlength="120" placeholder="Enter product name" required><div class="invalid-feedback" id="nameError" aria-live="polite"></div>
                    </div>
                    <div class="col-md-4">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" aria-describedby="categoryError" required>
                            <option value="">Select Category</option>
                            <option>Electronics</option><option>Furniture</option><option>Clothing</option><option>Food</option><option>Other</option>
                        </select><div class="invalid-feedback" id="categoryError" aria-live="polite"></div>
                    </div>
                    <div class="col-md-4">
                        <label for="product_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="product_date" name="product_date" aria-describedby="product_dateError" min="1000-01-01" max="9999-12-31" required><div class="invalid-feedback" id="product_dateError" aria-live="polite"></div>
                    </div>
                    <div class="col-md-4">
                        <label for="purchase_price" class="form-label">Purchase Price ($)</label>
                        <input type="number" class="form-control" id="purchase_price" name="purchase_price" aria-describedby="purchase_priceError" min="0.01" max="99999999.99" step="0.01" placeholder="0.00" required><div class="invalid-feedback" id="purchase_priceError" aria-live="polite"></div>
                    </div>
                    <div class="col-md-4">
                        <label for="selling_price" class="form-label">Selling Price ($)</label>
                        <input type="number" class="form-control" id="selling_price" name="selling_price" aria-describedby="selling_priceError" min="0.01" max="99999999.99" step="0.01" placeholder="0.00" required><div class="invalid-feedback" id="selling_priceError" aria-live="polite"></div>
                    </div>
                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" aria-describedby="quantityError" min="0" max="2147483647" step="1" placeholder="0" required><div class="invalid-feedback" id="quantityError" aria-live="polite"></div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" id="submitBtn" class="btn btn-primary">Save Product</button>
                    <button type="button" id="cancelBtn" class="btn btn-outline-secondary">Clear Form</button>
                </div>
            </form>
        </div>
    </section>
    <!-- Search and product records -->
    <section class="panel">
        <div class="panel-title list-title d-flex justify-content-between align-items-center gap-2">
            <h2 class="h5 mb-0">Product List</h2>
            <button type="button" id="deleteAll" class="btn btn-danger btn-sm">Delete All</button>
        </div>
        <div class="panel-body">
            <label for="search" class="form-label">Search Products</label>
            <input type="search" id="search" class="form-control mb-3" placeholder="Search ID, name, category, date, price, quantity or status">
            <div class="table-responsive">
                <table id="productTable" class="table table-bordered table-striped table-hover">
                    <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Date</th><th>Buy</th><th>Sell</th><th>Qty</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {
    let action = "create";
    let products = [];

    // Validate fields when users leave them or submit the form.
    const fields = ["name", "category", "product_date", "purchase_price", "selling_price", "quantity"];
    const touched = new Set();

    function fieldError(field) {
        const input = document.getElementById(field);
        const value = input.value.trim();
        if (!value) return "Please complete this field.";
        if (field === "name") {
            if (Array.from(value).length > 120 || !/\p{L}/u.test(value) ||
                !/^[\p{L}\p{N} .&+\/()'-]+$/u.test(value)) {
                return "Use letters and optional numbers or spaces. A name must contain a letter.";
            }
        } else if (field === "category") {
            if (!["Electronics", "Furniture", "Clothing", "Food", "Other"].includes(value)) return "Please select a category.";
        } else if (field === "product_date") {
            if (!input.validity.valid || !/^\d{4}-\d{2}-\d{2}$/.test(value)) return "Please enter a valid date.";
        } else if (field === "purchase_price" || field === "selling_price") {
            if (!/^\d{1,8}(\.\d{1,2})?$/.test(value) || Number(value) <= 0) {
                return "Price must be greater than 0, with up to two decimal places.";
            }
        } else if (field === "quantity") {
            if (!/^\d+$/.test(value) || Number(value) > 2147483647) return "Enter a whole number from 0 to 2147483647.";
        }
        return "";
    }

    function setFieldError(field, message) {
        const input = $("#" + field);
        input.toggleClass("is-invalid", Boolean(message)).attr("aria-invalid", message ? "true" : "false");
        $("#" + field + "Error").text(message);
    }

    function clearValidation() {
        touched.clear();
        fields.forEach(function (field) { setFieldError(field, ""); });
    }

    function validateForm() {
        let firstInvalid = null;
        fields.forEach(function (field) {
            touched.add(field);
            const message = fieldError(field);
            setFieldError(field, message);
            if (message && !firstInvalid) firstInvalid = field;
        });
        if (firstInvalid) document.getElementById(firstInvalid).focus();
        return !firstInvalid;
    }

    fields.forEach(function (field) {
        $("#" + field).on("blur change", function () {
            touched.add(field);
            setFieldError(field, fieldError(field));
        }).on("input", function () {
            if (touched.has(field)) setFieldError(field, fieldError(field));
        });
    });


    function showAlert(type, message) {
        $("#alertMessage").empty().append($("<div>").addClass("alert alert-" + type).text(message));
    }

    function resetForm() {
        $("#productForm")[0].reset();
        clearValidation();
        $("#id").val("");
        $("#formTitle").text("Add Product");
        $("#submitBtn").text("Save Product");
        action = "create";
    }

    // Send CRUD requests to the PHP endpoint.
    function request(data, done) {
        $.ajax({
            url: "products.php",
            method: "POST",
            data: data,
            dataType: "json",
            success: function (response) {
                if (response.status) done(response);
                else if (response.errors && Object.keys(response.errors).length) {
                    Object.keys(response.errors).forEach(function (field) {
                        if (fields.includes(field)) setFieldError(field, response.errors[field]);
                    });
                    const first = fields.find(function (field) { return response.errors[field]; });
                    if (first) document.getElementById(first).focus();
                } else showAlert("danger", response.message);
            },
            error: function () {
                showAlert("danger", "Could not reach the server. Check Apache and MySQL.");
            }
        });
    }

    // Quantity 0 is out of stock, 1–4 is low, and 5 or more is available.
    function stockStatus(quantity) {
        if (quantity === 0) return {label: "Out of Stock", style: "out"};
        if (quantity < 5) return {label: "Low Stock", style: "low"};
        return {label: "Available", style: "available"};
    }

    // Button labels describe the icons to screen readers.
    const actionIcons = {
        edit: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>',
        delete: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/></svg>'
    };

    function renderProducts() {
        const body = $("#productTable tbody").empty();
        const terms = $("#search").val().trim().toLowerCase().split(/\s+/).filter(Boolean);

        // Match each search word against all values shown in the row.
        const filtered = products.filter(function (p) {
            const qty = Number(p.quantity);
            const text = [p.id, p.name, p.category, p.product_date, p.purchase_price,
                "$" + Number(p.purchase_price).toFixed(2), p.selling_price,
                "$" + Number(p.selling_price).toFixed(2), qty, stockStatus(qty).label]
                .join(" ").toLowerCase();
            return terms.every(function (term) { return text.includes(term); });
        });

        if (!filtered.length) {
            const message = terms.length ? "No products match your search." : "No products found.";
            body.append($("<tr>").append($("<td colspan='9' class='text-center text-muted py-4'>").text(message)));
        }
        filtered.forEach(function (p) {
            const qty = Number(p.quantity);
            const status = stockStatus(qty);
            const row = $("<tr>");
            [p.id, p.name, p.category, p.product_date, "$" + Number(p.purchase_price).toFixed(2),
             "$" + Number(p.selling_price).toFixed(2), qty].forEach(function (value) {
                row.append($("<td>").text(value));
            });
            row.append($("<td>").append($("<span>").addClass("stock " + status.style).text(status.label)));
            const actions = $("<td class='actions'>");
            ["edit", "delete"].forEach(function (actionName) {
                const label = actionName === "edit" ? "Edit product" : "Delete product";
                const color = actionName === "edit" ? "btn-warning" : "btn-danger";
                const button = $("<button type='button'>")
                    .addClass("btn btn-sm icon-action " + color + " " + actionName)
                    .attr({"data-id": p.id, "aria-label": label + " " + p.name, "title": label})
                    .html(actionIcons[actionName]);
                actions.append(button);
            });
            row.append(actions);
            body.append(row);
        });
        $("#deleteAll").prop("disabled", products.length === 0);
    }


    // Reload records after a successful change.
    function loadProducts() {
        request({action: "readAll"}, function (response) {
            products = response.data;
            renderProducts();
        });
    }

    // Save or update using the current form action.
    $("#productForm").on("submit", function (event) {
        event.preventDefault();
        if (!validateForm()) return;
        request($(this).serialize() + "&action=" + action, function (response) {
            showAlert("success", response.message);
            resetForm();
            loadProducts();
        });
    });

    $("#cancelBtn").on("click", function () {
        resetForm();
        $("#alertMessage").empty();
    });
    $("#search").on("input", renderProducts);

    // Fill the form with the selected product.
    $(document).on("click", ".edit", function () {
        const id = $(this).attr("data-id");
        request({action: "read", id: id}, function (response) {
            clearValidation();
            const p = response.data;
            ["id", "name", "category", "product_date", "purchase_price", "selling_price", "quantity"].forEach(function (key) {
                $("#" + key).val(p[key]);
            });
            action = "update";
            $("#formTitle").text("Edit Product");
            $("#submitBtn").text("Update Product");
            $("#alertMessage").empty();
            document.getElementById("formPanel").scrollIntoView({behavior: "smooth"});
            $("#name").trigger("focus");
        });
    });

    // Confirm before deleting a record.
    $(document).on("click", ".delete", function () {
        const id = $(this).attr("data-id");
        if (!confirm("Delete this product?")) return;
        request({action: "delete", id: id}, function (response) {
            if ($("#id").val() === id) resetForm();
            showAlert("success", response.message);
            loadProducts();
        });
    });

    $("#deleteAll").on("click", function () {
        if (!confirm("Delete all products? This cannot be undone.")) return;
        request({action: "deleteAll"}, function (response) {
            resetForm();
            showAlert("success", response.message);
            loadProducts();
            document.getElementById("formPanel").scrollIntoView({behavior: "smooth"});
        });
    });

    loadProducts();
});
</script>
</body>
</html>
