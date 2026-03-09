<?php
    // session_start();
    $page_content = "Home";
    $page_title ="Dashboard";
    require_once('../../backend/auth.php');
    require_once('../../backend/connection.php');
    include('../master/header.php');
    include('../master/navbar.php');
?>
<?php
// TESTING SET DATA SESSION  LIKE LOGIN SYSTEM
    // $_SESSION['userid'] =12;
    // $_SESSION['users'] = "Vanak";
    // $_SESSION['role'] = "Staff";
    $userId = $_SESSION['userid'];
// TESTING SET DATA SESSION  LIKE LOGIN SYSTEM

    //   សម្រាប់ Admin
    if($_SESSION['role'] == "Admin"){
        $db = new Database();
        $sql = "SELECT COUNT(*) as 'total' FROM  users ORDER BY name;";
        $result = $db->mysqli->query($sql);
        $row = $result->fetch_assoc();
        $totalUser = $row['total'];
    
        $sql1= "SELECT COUNT(*) as 'clockin' FROM  attendances WHERE  date_clock_out IS NULL AND DATE(date)=CURDATE();";
        $result1 = $db->mysqli->query($sql1);
        $row1 = $result1->fetch_assoc();
        $totalClockin = $row1['clockin'];

        $sql2 ="SELECT location, COUNT(*) AS 'top' FROM attendances GROUP BY location ORDER BY top DESC LIMIT 1";
        $result2 = $db->mysqli->query($sql2);
        $row2 = $result2->fetch_assoc();
        $toplocation = $row2['location'];
        $top = $row2['top'];


    }
    //   សម្រាប់ Staff
    if( $_SESSION['role'] == "Staff"){
        $db = new Database();
        // ទាញយកទិន្នន័យ បុគ្គលិក បាន ចូលធ្វើការហើយ ឬនៅសម្រាប់ ថ្ងៃនេះ
        $sql = "SELECT * FROM  view_attendances_list WHERE  user_id=$userId  AND  NOT (date_clock_in <=> NULL)  AND date_clock_out IS NULL LIMIT 1";
        $result = $db->mysqli->query($sql);
        $row = $result->fetch_assoc();
        $ClockinUser = $row;
        // ពិនិត្យថា បុគ្គលិក បាន ចូលធ្វើការហើយ ឬនៅសម្រាប់ ថ្ងៃនេះ
        $sql1= "SELECT *   FROM  view_attendances_list WHERE  user_id=$userId  AND DATE(date)=CURDATE();";
        $result1 = $db->mysqli->query($sql1);
        $row1 = $result1->fetch_assoc();
        $dataClockin = $row1;
        $haveClockIn = false;
        if($row1>0&&$ClockinUser<=0){
             $haveClockIn = true;
        }
        //  កំណត់ Status នៅពេល បុគ្កលិកចូល និង​ចេញ
        if($ClockinUser>0){
            $_SESSION['status'] = "Clock In";
        }else{
            $_SESSION['status'] = "Clock Out";
        }
    }

?>
<main>
    <!-- Start Admin -->
    <?php if($_SESSION['role'] == "Admin"){?>
    <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
        <div>
            <div class=" flex  gap-4 items-center justify-center bg-white">
                <a href="#" class="w-[20rem] border-2 border-b-4 border-gray-200 rounded-xl hover:bg-gray-50">
                    <div class="grid grid-cols-6 p-5 gap-y-2">

                        <div class="col-span-5 md:col-span-4 ml-4">
                            <p class="text-gray-600 text-2xl font-bold font-kh ">សរុបបុគ្គលិក</p>
                            <p class="text-gray-400 font-kh">បុគ្គលិនទាំងអស់</p>
                        </div>

                        <div class="flex col-start-2 ml-4 md:col-start-auto md:ml-0 md:justify-end">
                            <p class="rounded-lg text-sky-500 font-bold bg-sky-100  py-1 px-3 text-sm w-fit h-fit text-3xl"> <?php echo $totalUser?> </p>
                        </div>
                    </div>
                </a>
                <a href="#" class="w-[2៥rem] border-2 border-b-4 border-gray-200 rounded-xl hover:bg-gray-50">
                    <div class="grid grid-cols-6 p-5 gap-y-2 w-full">
                        <div class="col-span-5 md:col-span-4 ml-4">
                            <p class="text-gray-600 text-2xl font-bold font-kh">សរុបបុគ្គលិកកំពុងធ្វើការ</p>
                            <p class="text-gray-400 font-kh">ចូលធ្វើការថ្ងែនេះ</p>
                        </div>
                        <div class="flex col-start-2 ml-4 md:col-start-auto md:ml-0 md:justify-end">
                            <p class="rounded-lg text-green-500 font-bold bg-green-100  py-1 px-3 text-sm w-fit h-fit text-3xl"> <?php echo $totalClockin?> </p>
                        </div>
                    </div>
                </a>
                <a href="#" class="w-[20rem] border-2 border-b-4 border-gray-200 rounded-xl hover:bg-gray-50">
                    <div class="grid grid-cols-6 p-4 ">
                        <!-- Profile Picture -->
                        <!-- Description -->
                        <div class="col-span-4 ">
                            <p class="text-gray-600  font-bold font-kh ">ទីតាំងច្រើនបំផុត</p>
                            <p class="text-gray-400 font-kh text-sm"><?php  echo $toplocation?><span class="px-2 mx-2 rounded bg-blue-400 text-white mt-[-10px]"><?php  echo $top?></span></p>
                        </div>
                        <!-- Price -->
                        <div>
                            <div class="flex items-end justify-end">
                                <p class="rounded-lg text-orange-500 font-bold bg-orange-100  py-1 px-3 text-sm  text-3xl"> HQ </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <!-- Replace with your content -->
        <div class="px-4 py-6 sm:px-0">
            <div class="">
                <div class="overflow-x-auto shadow">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden">
                            <table class="min-w-full divide-y-2 divide-gray-200 table-fixed ">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <!-- <th scope="col" class="p-4">
                                            <div class="flex items-center">
                                                <input id="checkbox-all" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" />
                                                <label for="checkbox-all" class="sr-only">checkbox</label>
                                            </div>
                                        </th> -->
                                        <th scope="col" class="font-medium  py-3 px-6 tracking-wider text-left text-gray-700 uppercase ">
                                            Employee Name
                                        </th>
                                        <th scope="col" class="font-medium  py-3 px-6  tracking-wider text-left text-gray-700 uppercase ">
                                            Date
                                        </th>
                                        <th scope="col" class="font-medium  py-3 px-6  tracking-wider  text-center text-gray-700 uppercase ">
                                            Clock-In
                                        </th>
                                        <th scope="col" class="font-medium  py-3 px-6  tracking-wider  text-center text-gray-700 uppercase ">
                                            Clock-Out
                                        </th>
                                        <th scope="col" class="font-medium  py-3 px-6  tracking-wider  text-center text-gray-700 uppercase ">
                                            Work Time
                                        </th>

                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y-2 divide-gray-200 " id="datatable">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /End replace -->
    </div>
    <?php }?>
    <!-- End Admin -->
    <!-- Start Staff -->
    <?php if($_SESSION['role'] == "Staff"){?>
    <div class="h-[calc(100vh-100px)]  bg-gray-100 py-5">
        <h1 class="mt-10 mb-1 text-center text-3xl font-bold font-kh text-gray-800">ម៉ោងចូលធ្វើការ</h1>
        <h1 class="mb-10 text-center text-xl   text-gray-600">Clock In</h1>
        <form id="submitForm">
            <input type="hidden" name="mode" value="<?php  echo $_SESSION['status']=="Clock In" ?"clockout":"clockin" ?>">
            <input type="hidden" name="txn_id" value="<?php  echo $_SESSION['status']=="Clock In" ?$ClockinUser['id']:"" ?>">

            <div class="mx-auto max-w-7xl justify-center px-6 md:flex md:space-x-6 xl:px-0">
                <div class="rounded-lg md:w-2/3">

                    <div class="justify-between mb-6 rounded-lg bg-white p-6 shadow sm:flex flex-col sm:justify-start">
                        <!-- Alert message -->
                        <?php if($haveClockIn==true) {?>
                        <div class="flex justify-center items-center m-1 font-medium py-1 px-2 bg-white rounded-md text-green-700 bg-green-100 border border-green-300 ">
                            <div slot="avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle w-5 h-5 mx-2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <div class="text-md font-normal  max-w-full flex-initial font-kh py-2">
                                អ្នកបាន ចូលធ្វើការថ្ងែនេះហើយ រយះពេល <?php echo $dataClockin['work_time']?> ម៉ោង!
                                ជួបគ្នាថ្ងៃស្អែក 👋
                            </div>
                            <div class="flex flex-auto flex-row-reverse">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x cursor-pointer hover:text-green-400 rounded-full w-5 h-5 ml-2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <?php }?>
                        <!-- Alert message -->

                        <div class=" mt-2 sm:ml-4 sm:flex sm:w-full sm:justify-between space-x-5 ">
                            <div class="mt-5 sm:mt-0">
                                <h1 class="font-bold text-xl text-gray-600">Staff Information</h1>
                                <div class="flex flex-col mt-2">
                                    <label for="staffName" class="text-gray-700 text-sm">Staff name</label>
                                    <input type="hidden" name="user" value="<?php echo $_SESSION['userid'];?>">
                                    <input type="text" id="staffName" value="<?php echo $_SESSION['users'];?>" readonly class="mt-2 bg-gray-100 border border-gray-300 text-gray-600 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-[400px] p-2  " >
                                </div>
                                <div class="flex flex-col mt-2">
                                    <label for="detectedLocation" class="text-gray-700 text-sm">📍 Location</label>
                                    <input type="text" id="detectedLocation" name="location" value="" class="mt-2 bg-white border-2 border-gray-300 text-gray-700 text-sm rounded p-2 block w-[400px] focus:ring-blue-500 focus:border-blue-500"  placeholder="Enter location or scan QR code...">
                                    <p class="text-gray-500 text-xs mt-1">💡 You can enter location manually or scan QR code</p>
                                </div>
                                <div class="flex flex-col mt-2">
                                    <label for="qrScanner" class="text-gray-700 text-sm">📱 QR Code Scanner</label>
                                    <input type="text" id="qrScanner" placeholder="Scan QR code or paste token here..." class="mt-2 border-2 border-blue-300 text-gray-900 text-sm rounded p-2 block w-[400px] focus:ring-blue-500 focus:border-blue-500" autocomplete="off">
                                    <button type="button" id="openQrModal" class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm flex items-center gap-2">
                                        📷 Open Camera Scanner
                                    </button>
                                    <div id="qrScanResult" class="mt-2 text-xs"></div>
                                </div>
                                <div class="flex flex-col mt-2">
                                    <label for="note" class="text-gray-700 text-sm">📝 Note (Optional)</label>
                                    <textarea name="note" id="note" rows="4" cols="56" class="mt-2 p-2 border border-gray-300 focus:ring-blue-500 focus:border-gray-500 rounded text-sm text-gray-900" placeholder="Enter any additional notes"></textarea>
                                </div>
                            </div>
                            <div class=" px-5 w-full ">
                                <h1 class="font-bold text-xl text-gray-600">⏰ System Info</h1>
                                <div class="flex flex-col mt-2">
                                    <label for="clockin-date" class="text-gray-700 text-sm">📅 Date</label>
                                    <input type="hidden" name="date" id="date">
                                    <input type="date" id="clockin-date" readonly class="mt-2 bg-gray-100  border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-full  p-2 ">
                                </div>
                                <div class="flex flex-col mt-2">
                                    <label class="text-gray-700 text-sm">📡 Your IP Address</label>
                                    <input type="text" id="userIp" readonly class="mt-2 bg-gray-100  border border-gray-300 text-gray-600 text-sm rounded p-2 block w-full font-mono">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Sub total -->
                <div class="mt-6 h-full rounded-lg border bg-white p-6 shadow md:mt-0 md:w-1/3">
                    <div class="mb-2 flex justify-between">
                        <p class="text-gray-700 upercase font-bold">Day Total </p>
                        <p class="text-gray-700 upercase font-bold">Status</p>
                    </div>
                    <div class="flex justify-between">
                        <input type="hidden" name="work_time" id="wkTime" value="">
                        <p class="text-green-600 font-bold text-lg  <?php  echo $_SESSION['status']=="Clock In" ? "daytotal":"" ?>">
                            <?php  echo $_SESSION['status']=="Clock In" ? $ClockinUser['work_time']:"--:--" ?>
                        </p>
                        <p class=" font-bold text-lg <?php  echo $_SESSION['status']=="Clock In" ? "text-green-600":"text-gray-500" ?>"><?php echo $_SESSION['status'] ?> </p>
                    </div>
                    <hr class="my-4" />
                    <div class="flex justify-between">
                        <p class="text-sm ">Location :</p>
                        <p class="mb-1 text-sm "><?php  echo $_SESSION['status']=="Clock In" ? $ClockinUser['location']:"" ?></p>
                    </div>
                    <div class="flex justify-between">
                        <p class="text-sm ">Note :</p>
                        <p class="mb-1 text-sm "><?php  echo $_SESSION['status']=="Clock In" ? $ClockinUser['note']:"" ?></p>
                    </div>
                    <div class="flex justify-between">
                        <p class="text-sm ">Device :</p>
                        <p class="mb-1 text-sm text-gray-400"><?php  echo $_SESSION['status']=="Clock In" ? $ClockinUser['device_name']:"" ?></p>
                    </div>
                    <button class="mt-6 w-full rounded-md  py-1.5 font-medium text-blue-50 bg-blue-500 hover:bg-blue-600  <?php  echo $haveClockIn==true ? 'opacity-40':'' ?>
                    <?php echo $_SESSION['status']!="Clock In"?"bg-blue-500 hover:bg-blue-600":"bg-red-500 hover:bg-red-600"?> " id="clockIn-btn" type="submit" <?php  echo $haveClockIn==true ? 'disabled':'' ?>>
                        <?php echo $_SESSION['status']!="Clock In"?"Clock In":"Clock Out"?>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <?php }?>
    <!-- End Staff -->
</main>
<script>
$.fn.startloading = function() {
    swal({
        title: "",
        text: "Processing......",
        buttons: false,
        closeOnClickOutside: false,
        timer: 0,
    });
}
$.fn.stoploading = function() {
    swal.close();
}
var emptyRow = `
        <tr class="hover:bg-gray-100">
            <td colspan="8" class="py-2 px-6 text-sm text-center  text-gray-900 whitespace-nowrap ">
                No record found 👻
            </td>
        </tr>
    `;
$.fn.RowTable = function(data) {
    var Row = `
           <tr class="hover:bg-gray-100">
            <td class="py-2 px-6 text-sm  text-gray-900 whitespace-nowrap ">
             ${data['name']}
            </td>
            <td class="py-2 px-6 text-sm  text-gray-900 whitespace-nowrap ">
              ${data['date']!=null?data['date']:""}
            </td>
            <td class="py-2 px-6 text-sm  text-center  text-gray-900 whitespace-nowrap ">
                ${data['date_clock_in']!=null?data['date_clock_in']:""}
            </td>
            <td class="py-2 px-6 text-sm   text-center  text-gray-900 whitespace-nowrap ">
                ${data['date_clock_out']!=null?data['date_clock_out']:"-- : --"}
            </td>
            <td class="py-2 px-6 text-sm text-center  text-gray-900 whitespace-nowrap ">
                <span class="text-green-600 ${data['date_clock_out']!=null?' ':'wk-time'}" >${data['work_time']!=null? data['work_time'] :""} </span > <span class="text-green-600">h</span>
            </td>
        </tr>
        `
    return Row;
};
var user_role = "<?php echo$_SESSION['role']; ?>";

if (user_role == "Admin") {
    $.fn.setTimerLoading = setInterval(function(e) {
        let wk = $('.wk-time');
        $.each(wk, function(indexes, data) {
            let datatime = $(data).text()
            if (datatime != null && datatime != undefined) {
                let time = datatime.split(":");
                let h = parseInt(time[0]);
                let m = parseInt(time[1]);
                let s = parseInt(time[2]);
                s++;
                if (s == 60) {
                    m++;
                    s = 00;
                }
                if (m == 60) {
                    h++;
                    m = 00;
                }
                h = ("0" + h).slice(-2);
                m = ("0" + m).slice(-2);
                s = ("0" + s).slice(-2);
                let returnDate = h + ':' + m + ':' + s;
                $(data).text(returnDate);
            }
        });
    }, 1000);
    $.fn.GetList = function() {
        $.fn.startloading();
        $.ajax({
            type: "GET",
            url: '../../backend/attendanceHandler.php',
            data: {
                mode: 'list-today',
            },
            dataType: "json",
            timeout: 10000,
            success: function(response) {
                $("#datatable").empty();
                $.fn.stoploading();
                if (!response || (Array.isArray(response) && response.length === 0)) {
                    $("#datatable").append(emptyRow);
                    return;
                }
                $.each(response, function(indexes, data) {
                    $("#datatable").append($.fn.RowTable(data));
                });
            },
            error: function(xhr, status, error) {
                $.fn.stoploading();
                console.log("Admin GetList Error:", status, error);
            }
        });
    }
    $.fn.GetList();
}

$.fn.setDate = function() {
    $('#clockin-date').val(moment(new Date()).format("YYYY-MM-DD"))
    var date = moment(new Date()).format("YYYY-MM-DD HH:mm:ss")
    $('#date').val(date);
}
if (user_role == "Staff") {
    $.fn.setTimerLoading = setInterval(function(e) {
        let wk = $('.daytotal');
        $.each(wk, function(indexes, data) {
            let datatime = $(data).text()
            if (datatime != null && datatime != undefined) {
                let time = datatime.split(":");
                let h = parseInt(time[0]);
                let m = parseInt(time[1]);
                let s = parseInt(time[2]);
                s++;
                if (s == 60) {
                    m++;
                    s = 00;
                }
                if (m == 60) {
                    h++;
                    m = 00;
                }
                h = ("0" + h).slice(-2);
                m = ("0" + m).slice(-2);
                s = ("0" + s).slice(-2);
                let returnDate = h + ':' + m + ':' + s;
                $(data).text(returnDate);
                $('#wkTime').val(returnDate);
            }
        });
    }, 1000);

    $.fn.setDate();

    // QR Code Validation
    $.fn.validateQrCode = function(qrToken) {
        if (!qrToken || qrToken.trim() === '') {
            swal('Error', 'Please scan or enter a valid QR code', 'error');
            $('#detectedLocation').val('');
            $('#qrScanResult').html('<span class="text-red-600">❌ Invalid QR code</span>');
            return;
        }
        
        $.ajax({
            type: "POST",
            url: '../../backend/validateQr.php',
            data: { qr_token: qrToken.trim() },
            dataType: "json",
            xhrFields: { withCredentials: true },
            success: function(response) {
                console.log('QR response:', response);
                
                if (response.valid) {
                    // Valid QR - show green
                    $('#detectedLocation').val('✅ ' + response.location_name);
                    $('#detectedLocation').removeClass('border-red-300 bg-red-50 text-red-700 border-orange-300 bg-orange-50 text-orange-700').addClass('border-green-300 bg-green-50 text-green-700');
                    $('#qrScanResult').html('<span class="text-green-600">✅ Location verified: ' + response.location_name + '</span>');
                    $('#clockIn-btn').prop('disabled', false).removeClass('opacity-50 cursor-not-allowed');
                    $('#qrScanner').val(''); // Clear scanner
                } else {
                    // Invalid QR
                    $('#detectedLocation').val('');
                    $('#detectedLocation').removeClass('border-green-300 bg-green-50 text-green-700 border-orange-300 bg-orange-50 text-orange-700').addClass('border-red-300 bg-red-50 text-red-700');
                    $('#qrScanResult').html('<span class="text-red-600">❌ ' + (response.error || 'Invalid QR code') + '</span>');
                    $('#clockIn-btn').prop('disabled', true).addClass('opacity-50 cursor-not-allowed');
                }
            },
            error: function() {
                $('#qrScanResult').html('<span class="text-red-600">❌ Error validating QR code</span>');
                $('#clockIn-btn').prop('disabled', true).addClass('opacity-50 cursor-not-allowed');
            }
        });
    };
    
    // QR Scanner Input Handler
    $('#qrScanner').on('change', function() {
        let qrValue = $(this).val();
        if (qrValue) {
            $.fn.validateQrCode(qrValue);
        }
    });
    
    // Open camera scanner modal
    $('#openQrModal').click(function() {
        // For now, show a simple prompt. In production, integrate with a QR library like jsQR or html5-qrcode
        let qrCode = prompt('📱 Enter QR Token or scan with device:');
        if (qrCode) {
            $.fn.validateQrCode(qrCode);
        }
    });
    
    // Disable clock in by default until QR is scanned
    // Removed - allow manual entry
    // $('#clockIn-btn').prop('disabled', true).addClass('opacity-50 cursor-not-allowed');

    $('#submitForm').submit(function(e) {
        $.fn.setDate();
        $.fn.startloading();
        e.preventDefault();
        
        // Get location - either from QR or manual entry
        let location = $('#detectedLocation').val() || $('#location').val();
        if (!location || location.trim() === '') {
            $.fn.stoploading();
            swal('Error', 'Location is required', 'error');
            return false;
        }
        
        // Update the location field with scanned value if available
        if ($('#detectedLocation').val()) {
            $('input[name="location"]').val($('#detectedLocation').val());
        }
        
        $.ajax({
            type: "POST",
            url: '../../backend/attendanceHandler.php',
            data: $(this).serialize(),
            dataType: "json",
            timeout: 10000,
            success: function(response) {
                $.fn.stoploading();
                if (typeof response == 'object' && response.error != null) {
                    swal("Errors ", response.error, "error");
                    return;
                }
                if (response) {
                    swal("Successfully ", "Operation was successfully processed ", "success");
                    $('#submitForm')[0].reset();
                    window.setTimeout('location.reload()', 3000);
                }
            },
            error: function(xhr, status, error) {
                $.fn.stoploading();
                var errorMsg = "Error processing request";
                if (status === 'timeout') {
                    errorMsg = "Request timeout - Server may be slow";
                } else if (status === 'parsererror') {
                    errorMsg = "Invalid server response";
                } else if (xhr.status >= 500) {
                    errorMsg = "Server error: " + xhr.status;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                swal("Error", errorMsg, "error");
                console.log("Submit Error:", status, error, xhr.responseText);
            }
        });

    });
}
</script>

<!-- QR Scanner Modal -->
<div id="qrScannerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold mb-4">📷 Scan QR Code</h2>
        
        <!-- Tabs for Camera vs Image Upload -->
        <div class="flex gap-2 mb-4">
            <button type="button" class="scanTab active flex-1 px-4 py-2 bg-blue-600 text-white rounded" data-tab="camera">
                📷 Camera
            </button>
            <button type="button" class="scanTab flex-1 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded" data-tab="upload">
                📁 Upload Image
            </button>
        </div>
        
        <!-- Camera Scanner -->
        <div id="cameraTab" class="scanTabContent">
            <div id="qr-reader" style="width: 100%; min-height: 300px; border: 2px solid #0066cc; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #f0f0f0;">
                <p class="text-gray-500 text-center">Loading camera...</p>
            </div>
        </div>
        
        <!-- Image Upload Scanner -->
        <div id="uploadTab" class="scanTabContent hidden">
            <div class="border-2 border-dashed border-blue-300 rounded p-4 text-center">
                <label for="qrImageInput" class="cursor-pointer">
                    <p class="text-gray-600 mb-2">📁 Click to select image or drag & drop</p>
                    <input 
                        type="file" 
                        id="qrImageInput" 
                        accept="image/*" 
                        class="hidden"
                    >
                </label>
            </div>
            
            <div id="uploadPreview" class="mt-4 hidden">
                <img id="uploadedImage" src="" alt="Uploaded QR Code" style="max-width: 100%; max-height: 300px; border-radius: 8px;">
                <button type="button" id="scanImageBtn" class="mt-4 w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    🔍 Scan Image
                </button>
            </div>
        </div>
        
        <div id="scanStatus" class="mt-4 text-sm text-gray-600"></div>
        
        <button type="button" id="closeScannerBtn" class="mt-4 w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            Close Scanner
        </button>
    </div>
</div>

<!-- Load QR Code Scanner Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsQR/1.4.0/jsQR.js"></script>

<script>
let scanner = null;
let scannerActive = false;

// Tab switching
$('.scanTab').click(function() {
    const tabName = $(this).data('tab');
    
    // Update active tab button
    $('.scanTab').removeClass('bg-blue-600').addClass('bg-gray-600');
    $(this).removeClass('bg-gray-600').addClass('bg-blue-600');
    
    // Hide all tabs
    $('.scanTabContent').addClass('hidden');
    
    // Show selected tab
    $('#' + tabName + 'Tab').removeClass('hidden');
    
    // Stop camera when switching to upload
    if (tabName === 'upload' && window.html5QrCodeScanner) {
        window.html5QrCodeScanner.stop().catch(err => console.error('Error stopping scanner:', err));
    }
    
    // Start camera when switching back to camera
    if (tabName === 'camera') {
        startHTML5QRScanner();
    }
});

// File input change handler
$('#qrImageInput').on('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            $('#uploadedImage').attr('src', event.target.result);
            $('#uploadPreview').removeClass('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Drag and drop
$('#uploadTab').on('dragover', function(e) {
    e.preventDefault();
    $(this).css('background-color', '#e3f2fd');
});

$('#uploadTab').on('dragleave', function() {
    $(this).css('background-color', 'transparent');
});

$('#uploadTab').on('drop', function(e) {
    e.preventDefault();
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        $('#qrImageInput')[0].files = files;
        $('#qrImageInput').trigger('change');
    }
});

// Scan image
$('#scanImageBtn').click(function() {
    const img = new Image();
    img.onload = function() {
        const canvas = document.createElement('canvas');
        canvas.width = img.width;
        canvas.height = img.height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0);
        
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const code = jsQR(imageData.data, imageData.width, imageData.height);
        
        if (code) {
            console.log('QR Code found in image:', code.data);
            $.fn.validateQrCode(code.data);
            
            // Close scanner modal
            setTimeout(() => {
                $('#qrScannerModal').addClass('hidden');
                scannerActive = false;
            }, 500);
        } else {
            $('#scanStatus').html('<span class="text-red-600">❌ No QR code found in image. Try another image.</span>');
        }
    };
    img.src = $('#uploadedImage').attr('src');
});

$.fn.startQRScanner = function() {
    console.log('Starting QR Scanner...');
    $('#qrScannerModal').removeClass('hidden');
    scannerActive = true;
    
    // Use html5-qrcode library for better camera support
    if (!window.html5QrCodeLoaded) {
        const html5QrCodeScript = document.createElement('script');
        html5QrCodeScript.src = 'https://unpkg.com/html5-qrcode@2.20.10/minified/html5-qrcode.min.js';
        html5QrCodeScript.onload = function() {
            window.html5QrCodeLoaded = true;
            startHTML5QRScanner();
        };
        document.head.appendChild(html5QrCodeScript);
    } else {
        startHTML5QRScanner();
    }
};

function startHTML5QRScanner() {
    console.log('Initializing HTML5 QR Code Scanner');
    
    try {
        const html5QrCode = new Html5Qrcode("qr-reader");
        
        const config = {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };
        
        html5QrCode.start(
            { facingMode: "environment" },
            config,
            onQRCodeSuccess,
            onQRCodeError
        ).catch(err => {
            console.error('Error starting QR Code scanner:', err);
            $('#scanStatus').html('<span class="text-red-600">❌ Camera access denied or not available. Use "Upload Image" tab instead.</span>');
        });
        
        // Store reference for later cleanup
        window.html5QrCodeScanner = html5QrCode;
    } catch (err) {
        console.error('Error initializing QR scanner:', err);
        $('#scanStatus').html('<span class="text-red-600">❌ Failed to initialize scanner. Try the "Upload Image" tab.</span>');
    }
}

function onQRCodeSuccess(decodedText, decodedResult) {
    console.log('QR Code detected:', decodedText);
    
    if (decodedText && decodedText.trim()) {
        // Stop scanner
        if (window.html5QrCodeScanner) {
            window.html5QrCodeScanner.stop().then(() => {
                console.log('QR Scanner stopped');
            }).catch(err => console.error('Error stopping scanner:', err));
        }
        
        // Validate and use the QR code
        $.fn.validateQrCode(decodedText.trim());
        
        // Close scanner modal
        setTimeout(() => {
            $('#qrScannerModal').addClass('hidden');
            scannerActive = false;
        }, 500);
    }
}

function onQRCodeError(errorMessage) {
    // Silently continue scanning (don't show error for every frame)
}

// Close scanner button
$('#closeScannerBtn').click(function() {
    if (window.html5QrCodeScanner) {
        window.html5QrCodeScanner.stop().then(() => {
            console.log('QR Scanner stopped by user');
        }).catch(err => console.error('Error stopping scanner:', err));
    }
    $('#qrScannerModal').addClass('hidden');
    scannerActive = false;
});

// Open scanner modal
$('#openQrModal').click(function(e) {
    e.preventDefault();
    $.fn.startQRScanner();
});

// Manual QR token input
$('#qrScanner').on('keypress', function(e) {
    if (e.which === 13) {  // Enter key
        e.preventDefault();
        const qrValue = $(this).val().trim();
        if (qrValue) {
            $.fn.validateQrCode(qrValue);
        }
    }
});
</script>
<?php
    $page_content = "index";
    include('../master/footer.php');
?>