

/* ===== SIDEBAR TOGGLE ===== */
function toggleSidebar(event) {
    if (event) event.stopPropagation();
    document.querySelector(".sidebar").classList.toggle("active");
}

/* ===== CLOSE ON OUTSIDE CLICK ===== */
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".sidebar");
    const toggleBtn = document.querySelector(".menu-toggle");

    if (!sidebar || !toggleBtn) return;

    // prevent closing when clicking inside sidebar
    sidebar.addEventListener("click", function (e) {
        e.stopPropagation();
    });

    // prevent toggle button click from bubbling
    toggleBtn.addEventListener("click", function (e) {
        e.stopPropagation();
    });

    // close when clicking outside
    document.addEventListener("click", function () {
        sidebar.classList.remove("active");
    });

});
















// $(document).ready(function() {
//     console.log("Universal DataTables script loaded");

//     // Initialize DataTables on all tables with the class 'display'
//     $('.display').each(function() {
//         if (!$.fn.DataTable.isDataTable(this)) {
//             $(this).DataTable({
//                 responsive: true,
//                 autoWidth: false,
//                 // Additional options as needed
//             });
//             console.log("DataTable initialized for:", this);
//         }
//     });

//     // Adjust DataTables when a Bootstrap tab is shown
//     $('a[data-toggle="tab"]').on('shown.tab', function(e) {
//         // Check if e is defined and has a target
//         if (e && e.target) {
//             var target = $(e.target).attr("href"); // e.g., "#menu2"
//             if (target) {
//                 $(target).find('.display').each(function(){
//                     var table = $(this).DataTable();
//                     table.columns.adjust().responsive.recalc();
//                     console.log("Adjusted DataTable columns for table in tab:", target);
//                 });
//             }
//         }
//     });
// });
