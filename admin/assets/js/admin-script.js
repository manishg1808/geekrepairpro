// admin/assets/js/admin-script.js

document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Sidebar Toggle for Mobile View
    const sidebarToggle = document.getElementById('sidebar-toggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            document.body.classList.toggle('sidebar-open');
        });
    }

    const sidebar = document.getElementById('admin-sidebar');
    if (sidebar) {
        sidebar.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // Close sidebar if user clicks main content area when sidebar is open on mobile
    const mainContent = document.getElementById('admin-content');
    if (mainContent) {
        mainContent.addEventListener('click', function () {
            if (document.body.classList.contains('sidebar-open')) {
                document.body.classList.remove('sidebar-open');
            }
        });
    }

    // 2. Image Upload Preview
    const imageInput = document.getElementById('product-image-input');
    const imagePreview = document.getElementById('product-image-preview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Product Image Preview">`;
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.innerHTML = `<span class="text-muted">No Image Chosen</span>`;
            }
        });
    }

    // 3. Confirm Delete Actions
    const deleteButtons = document.querySelectorAll('.confirm-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const message = this.getAttribute('data-message') || "Are you sure you want to delete this item? This action cannot be undone.";
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // 4. Dynamic Specifications Fields (For Add/Edit Product)
    const addSpecBtn = document.getElementById('add-spec-btn');
    const specsContainer = document.getElementById('specs-container');
    if (addSpecBtn && specsContainer) {
        addSpecBtn.addEventListener('click', function () {
            const rowCount = specsContainer.querySelectorAll('.spec-row').length;
            const newRow = document.createElement('div');
            newRow.className = 'row g-2 mb-2 spec-row';
            newRow.innerHTML = `
                <div class="col-5">
                    <input type="text" name="spec_key[]" class="form-control" placeholder="Key (e.g. Print Speed)" required>
                </div>
                <div class="col-6">
                    <input type="text" name="spec_value[]" class="form-control" placeholder="Value (e.g. 25 ppm)" required>
                </div>
                <div class="col-1 text-end">
                    <button type="button" class="btn btn-outline-danger remove-spec-row"><i class="fas fa-trash"></i></button>
                </div>
            `;
            specsContainer.appendChild(newRow);
        });

        // Event delegation to remove spec row
        specsContainer.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-spec-row') || e.target.closest('.remove-spec-row')) {
                const row = e.target.closest('.spec-row');
                if (row) {
                    row.remove();
                }
            }
        });
    }
});
