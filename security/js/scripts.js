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



// Global Configuration
const maxBackDaysForEntryDateAllRegister = 7; // Change this value anytime (Example: 7, 15, 30)



var generatorStoreIds = [2, 16, 47, 65, 200, 382, 426,438,507];