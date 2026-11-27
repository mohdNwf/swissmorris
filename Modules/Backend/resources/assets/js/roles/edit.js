"use strict";

document.addEventListener("DOMContentLoaded", function() {
    const selectAllCheckbox = document.getElementById('select_all_permissions');
    const groupCheckboxes = document.querySelectorAll('.group-checkbox');
    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');

    if (!selectAllCheckbox) return;

    // Helper function to update the global "Select All" status
    function updateSelectAllStatus() {
        const allChecked = Array.from(permissionCheckboxes).every(c => c.checked);
        selectAllCheckbox.checked = allChecked;
    }

    // Initialize status on page load
    updateSelectAllStatus();

    // Handle global "Select All" checkbox
    selectAllCheckbox.addEventListener('change', function() {
        const isChecked = this.checked;
        groupCheckboxes.forEach(cb => cb.checked = isChecked);
        permissionCheckboxes.forEach(cb => cb.checked = isChecked);
    });
    
    // Handle "Select All in Group" checkbox logic
    groupCheckboxes.forEach(groupCheckbox => {
        groupCheckbox.addEventListener('change', function() {
            const groupId = this.id;
            const permissionsInGroup = document.querySelectorAll(`.permission-checkbox[data-group="${groupId}"]`);
            
            permissionsInGroup.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            
            updateSelectAllStatus();
        });
    });

    // If all items in a group are checked, check the group checkbox automatically
    permissionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const groupId = this.getAttribute('data-group');
            const allInGroup = document.querySelectorAll(`.permission-checkbox[data-group="${groupId}"]`);
            const groupCheckbox = document.getElementById(groupId);
            
            const allChecked = Array.from(allInGroup).every(c => c.checked);
            groupCheckbox.checked = allChecked;
            
            updateSelectAllStatus();
        });
    });
});
