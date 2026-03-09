<?php
    $page_content = "Department";
    $page_title ="Department";
    require_once('../../backend/auth.php');
    require_once('../../backend/adminAuth.php');
    include('../master/header.php');
    include('../master/navbar.php');
?>
<main>
    <div class="mx-auto max-w-screen-2xl py-6 sm:px-6 lg:px-8">
        <!-- Replace with your content -->
        <div class="px-4 sm:px-0">
            <div class="">
                <div class="flex justify-between mb-4">
                    <!-- <h1 class="text-2xl  mb-5">Actions</h1> -->
                    <div class=" flex space-x-2">
                        <label for="table-search" class="sr-only">Search</label>
                        <div class="relative">
                            <input type="text" id="table-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-50  p-2  " placeholder="Search for items">
                        </div>
                        <div class=" flex items-center justify-end ">
                            <button id="btn-search" class="bg-gray-800 hover:bg-gray-700 rounded-lg px-3   py-2 text-gray-50 hover:shadow-xl transition duration-150   text-lg ">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-end rounded-md shadow-sm space-x-3">
                        <button id="btn-add" class="bg-blue-700 hover:bg-blue-600 rounded-lg flex space-x-2 px-3 py-2 items-center justify-center text-gray-50 hover:shadow-xl transition duration-150   text-sm ">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add</span>
                        </button>
                        <button id="btn-delete" class=" hidden bg-gray-800 hover:bg-gray-700 rounded-lg flex space-x-2 px-3 py-2  items-center justify-center text-gray-50 hover:shadow-xl transition duration-150   text-sm ">
                            <i class="fa-solid fa-trash"></i>
                            <span>Delete</span>
                        </button>
                    </div>
                    <!-- <hr class="mt-5 border border-slate-100"> -->
                </div>
                <div class="overflow-x-auto shadow-sm">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden">
                            <table class="min-w-full divide-y-2 divide-gray-200 table-fixed ">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="font-medium py-3 px-6 tracking-wider text-left text-gray-700 uppercase ">
                                            Code
                                        </th>
                                        <th scope="col" class="font-medium py-3 px-6 tracking-wider text-left text-gray-700 uppercase ">
                                            Name
                                        </th>
                                        <th scope="col" class="font-medium py-3 px-6  tracking-wider text-left text-gray-700 uppercase ">
                                            Description
                                        </th>
                                        <th scope="col" class="p-4">
                                            <span class="sr-only">Edit</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y-2 divide-gray-200 " id="datatable">
                                    <!-- Data Table -->
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /End replace -->
    </div>
</main>
<script type="text/javascript">
$(document).ready(function () {

    /* ================= Loading ================= */
    $.fn.startloading = function () {
        swal({
            title: "",
            text: "Processing...",
            buttons: false,
            closeOnClickOutside: false
        });
    };

    $.fn.stoploading = function () {
        swal.close();
    };

    /* ================= Empty Row ================= */
    const emptyRow = `
        <tr>
            <td colspan="4" class="py-3 text-center text-gray-500">
                No record found 👻
            </td>
        </tr>
    `;

    /* ================= Row Template ================= */
    $.fn.RowTable = function (data) {
        return `
        <tr class="hover:bg-gray-100">
            <td class="py-2 px-6">${data.code_name}</td>
            <td class="py-2 px-6">${data.name}</td>
            <td class="py-2 px-6">${data.description ?? ''}</td>
            <td class="py-2 px-6 text-right space-x-2">
                     <a href="update.php?id=${data.id}"
                         class="bg-gray-800 text-white px-4 py-1 rounded">
                         Edit
                     </a>
                <button onclick="$.fn.deleteDept(${data.id})"
                        class="bg-red-700 text-white px-4 py-1 rounded">
                   Delete
                </button>
            </td>
        </tr>
        `;
    };

    /* ================= Get List ================= */
    $.fn.GetList = function () {
        $.fn.startloading();
        $.ajax({
            type: "GET",
            url: "../../backend/departmentHandler.php",
            data: { mode: "list" },
            dataType: "json",
            success: function (response) {
                $("#datatable").empty();
                $.fn.stoploading();

                if (!response || response.length === 0) {
                    $("#datatable").append(emptyRow);
                    return;
                }

                $.each(response, function (i, row) {
                    $("#datatable").append($.fn.RowTable(row));
                });
            },
            error: function () {
                $.fn.stoploading();
                swal("Error", "Failed to load data", "error");
            }
        });
    };

    $.fn.GetList();

    /* ================= Search ================= */
    $("#btn-search").click(function () {
        const search = $("#table-search").val().trim();

        if (search === "") {
            $.fn.GetList();
            return;
        }

        $.fn.startloading();
        $.ajax({
            type: "GET",
            url: "../../backend/departmentHandler.php",
            data: { mode: "search", search: search },
            dataType: "json",
            success: function (response) {
                $("#datatable").empty();
                $.fn.stoploading();

                if (!response || response.length === 0) {
                    $("#datatable").append(emptyRow);
                    return;
                }

                $.each(response, function (i, row) {
                    $("#datatable").append($.fn.RowTable(row));
                });
            },
            error: function () {
                $.fn.stoploading();
                swal("Error", "Search failed", "error");
            }
        });
    });

    /* ================= Add ================= */
    $("#btn-add").click(function () {
        window.location.href = "create.php";
    });

    /* ================= Delete ================= */
    $.fn.deleteDept = function (id) {
        swal({
            title: "Are you sure?",
            text: "This department will be deleted",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then((willDelete) => {
            if (!willDelete) return;

            $.fn.startloading();
            $.ajax({
                type: "POST",
                url: "../../backend/departmentHandler.php",
                data: { mode: "delete", id: id },
                dataType: "json",
                success: function (response) {
                    $.fn.stoploading();
                    if (response.error) {
                        swal("Error", response.error, "error");
                        return;
                    }
                    swal("Success", "Deleted successfully", "success");
                    $.fn.GetList();
                },
                error: function () {
                    $.fn.stoploading();
                    swal("Error", "Delete failed", "error");
                }
            });
        });
    };
});
</script>
<?php
    $page_content = "index";
    include('../master/footer.php');
?>