<?php
    $page_content = "Location";
    $page_title ="Location Management";
    require_once('../../backend/auth.php');
    require_once('../../backend/adminAuth.php');
    include('../master/header.php');
    include('../master/navbar.php');
?>
<main>
    <div class="mx-auto max-w-screen-2xl py-6 sm:px-6 lg:px-8">
        <div class="px-4 sm:px-0">
            <div class="">
                <div class="flex justify-between mb-4">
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
                            <span>Add Location</span>
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto shadow-sm">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden">
                            <table class="min-w-full divide-y-2 divide-gray-200 table-fixed ">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="font-medium py-3 px-6 tracking-wider text-left text-gray-700 uppercase ">
                                            Location Name
                                        </th>
                                        <th scope="col" class="font-medium py-3 px-6 tracking-wider text-left text-gray-700 uppercase ">
                                            IP Address
                                        </th>
                                        <th scope="col" class="font-medium py-3 px-6  tracking-wider text-left text-gray-700 uppercase ">
                                            Description
                                        </th>
                                        <th scope="col" class="font-medium py-3 px-6  tracking-wider  text-center text-gray-700 uppercase ">
                                            Status
                                        </th>
                                        <th scope="col" class="font-medium py-3 px-6  tracking-wider  text-center text-gray-700 uppercase ">
                                            QR Code
                                        </th>
                                        <th scope="col" class="p-4">
                                            <span class="sr-only">Action</span>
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
    </div>
</main>

<!-- Modal for Add/Edit -->
<div id="locationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold mb-4" id="modalTitle">Add Location</h2>
        <form id="locationForm">
            <input type="hidden" name="mode" id="formMode" value="create">
            <input type="hidden" name="id" id="locationId">
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Location Name</label>
                <input type="text" id="locationName" name="name" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">IP Address (optional)</label>
                <input type="text" id="locationIp" name="ip_address" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g., 192.168.1.10 or 192.168.1.0/24">
                <p class="text-gray-500 text-xs mt-1">Single IP: 192.168.1.10 | CIDR range: 192.168.1.0/24 | (Optional, staff will use QR instead)</p>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                <textarea id="locationDesc" name="description" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">QR Token (Auto-generated)</label>
                <input type="text" id="locationQrToken" name="qr_token" readonly class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-100 focus:outline-none" placeholder="Auto-generated on creation">
                <p class="text-gray-500 text-xs mt-1">This unique token will be used for QR code scanning</p>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" id="closeModal" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $.fn.startloading = function() {
        swal({
            title: "",
            text: "Processing...",
            buttons: false,
            closeOnClickOutside: false
        });
    }
    $.fn.stoploading = function() {
        swal.close();
    }

    const emptyRow = `
        <tr>
            <td colspan="5" class="py-3 text-center text-gray-500">
                No locations found 👻
            </td>
        </tr>
    `;

    $.fn.RowTable = function(data) {
        return `
        <tr class="hover:bg-gray-100">
            <td class="py-2 px-6">${data.name}</td>
            <td class="py-2 px-6 font-mono text-sm">${data.ip_address}</td>
            <td class="py-2 px-6">${data.description ?? ''}</td>
            <td class="py-2 px-6 text-center">
                <span class="px-3 py-1 rounded-full text-sm ${data.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'}">
                    ${data.is_active ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td class="py-2 px-6 text-center">
                <a href="../../backend/generateQr.php?id=${data.id}" target="_blank" class="bg-purple-600 text-white px-3 py-1 rounded text-sm hover:bg-purple-700">📱 QR Code</a>
            </td>
            <td class="py-2 px-6 text-right space-x-2">
                <button onclick="$.fn.editLocation(${data.id})" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Edit</button>
                <button onclick="$.fn.deleteLocation(${data.id})" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Delete</button>
            </td>
        </tr>
        `;
    };

    $.fn.GetList = function() {
        $.fn.startloading();
        $.ajax({
            type: "GET",
            url: '../../backend/locationHandler.php',
            data: { mode: 'list' },
            dataType: "json",
            success: function(response) {
                $("#datatable").empty();
                $.fn.stoploading();

                if (!response || response.length === 0) {
                    $("#datatable").append(emptyRow);
                    return;
                }

                $.each(response, function(i, row) {
                    $("#datatable").append($.fn.RowTable(row));
                });
            },
            error: function() {
                $.fn.stoploading();
                swal("Error", "Failed to load locations", "error");
            }
        });
    };

    $.fn.GetList();

    // Modal controls
    $('#btn-add').click(function() {
        $('#formMode').val('create');
        $('#modalTitle').text('Add Location');
        $('#locationId').val('');
        $('#locationName').val('');
        $('#locationIp').val('');
        $('#locationDesc').val('');
        $('#locationModal').removeClass('hidden');
    });

    $('#closeModal').click(function() {
        $('#locationModal').addClass('hidden');
    });

    $.fn.editLocation = function(id) {
        $.ajax({
            type: "GET",
            url: '../../backend/locationHandler.php',
            data: { mode: 'edit', id: id },
            dataType: "json",
            success: function(response) {
                $('#formMode').val('update');
                $('#modalTitle').text('Edit Location');
                $('#locationId').val(response.id);
                $('#locationName').val(response.name);
                $('#locationIp').val(response.ip_address);
                $('#locationDesc').val(response.description);
                $('#locationModal').removeClass('hidden');
            },
            error: function() {
                swal("Error", "Failed to load location", "error");
            }
        });
    };

    $.fn.deleteLocation = function(id) {
        swal({
            title: "Are you sure?",
            text: "This location will be deleted",
            icon: "warning",
            buttons: true,
            dangerMode: true
        }).then((willDelete) => {
            if (!willDelete) return;

            $.fn.startloading();
            $.ajax({
                type: "POST",
                url: '../../backend/locationHandler.php',
                data: { mode: "delete", id: id },
                dataType: "json",
                success: function(response) {
                    $.fn.stoploading();
                    swal("Success", "Location deleted", "success");
                    $.fn.GetList();
                },
                error: function() {
                    $.fn.stoploading();
                    swal("Error", "Failed to delete location", "error");
                }
            });
        });
    };

    // Form submit
    $('#locationForm').submit(function(e) {
        e.preventDefault();
        $.fn.startloading();
        
        $.ajax({
            type: "POST",
            url: '../../backend/locationHandler.php',
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                $.fn.stoploading();
                if (response.error) {
                    swal("Error", response.error, "error");
                    return;
                }
                swal("Success", "Location saved successfully", "success");
                $('#locationModal').addClass('hidden');
                $.fn.GetList();
            },
            error: function() {
                $.fn.stoploading();
                swal("Error", "Failed to save location", "error");
            }
        });
    });

    // Search functionality
    $("#btn-search").click(function() {
        var search = $("#table-search").val().trim();
        if (search === "") {
            $.fn.GetList();
            return;
        }
        // Simple client-side search
        var rows = $("#datatable tr");
        rows.each(function() {
            var row = $(this);
            var text = row.text().toLowerCase();
            if (text.includes(search.toLowerCase())) {
                row.show();
            } else {
                row.hide();
            }
        });
    });
});
</script>

<?php
    include('../master/footer.php');
?>
