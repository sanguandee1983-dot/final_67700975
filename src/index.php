<!DOCTYPE html>
<html lang="th" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Management - 67700975</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=IBM+Plex+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery Confirm -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
    
    <style>
        body {
            font-family: 'Inter', 'IBM Plex Sans Thai', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .table-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="h-full text-slate-900 overflow-x-hidden">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/20 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1m0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Member Dashboard</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium bg-white/10 px-3 py-1 rounded-full">ID: 67700975</span>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header Section -->
        <div class="mb-10 text-center sm:text-left flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">ระบบจัดการข้อมูลสมาชิก</h1>
                <p class="mt-2 text-slate-500 text-lg">จัดการรายชื่อสมาชิกและบุคลากรอย่างมีประสิทธิภาพ</p>
            </div>
            <div>
                <button onclick="scrollToForm()" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-semibold rounded-2xl shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-105 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    เพิ่มสมาชิกใหม่
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Form Section -->
            <div class="lg:col-span-4" id="form-container">
                <div class="glass border border-white/40 rounded-3xl p-8 shadow-xl sticky top-24">
                    <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center" id="formTitle">
                        <span id="titleIcon" class="p-1.5 bg-indigo-50 rounded-lg mr-3 text-indigo-600">
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        </span>
                        <span>เพิ่มข้อมูลสมาชิก</span>
                    </h2>
                    
                    <form id="memberForm" class="space-y-6">
                        <input type="hidden" name="action" id="action" value="add">
                        <input type="hidden" name="id" id="member_pk">
                        
                        <div>
                            <label for="member_id" class="block text-sm font-semibold text-slate-700 mb-2 ml-1">รหัสนักศึกษา/บุคลากร</label>
                            <input type="text" name="member_id" id="member_id" required
                                class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all placeholder-slate-400"
                                placeholder="เช่น 41970334">
                        </div>

                        <div>
                            <label for="fullname" class="block text-sm font-semibold text-slate-700 mb-2 ml-1">ชื่อ-นามสกุล</label>
                            <input type="text" name="fullname" id="fullname" required
                                class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all placeholder-slate-400"
                                placeholder="เช่น นายสมชาย มั่นคง">
                        </div>

                        <div>
                            <label for="faculty" class="block text-sm font-semibold text-slate-700 mb-2 ml-1">คณะต้นสังกัด</label>
                            <input type="text" name="faculty" id="faculty" required
                                class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all placeholder-slate-400"
                                placeholder="เช่น คณะเทคโนโลยีสารสนเทศ">
                        </div>

                        <div class="pt-4 flex gap-3">
                            <button type="submit" id="btnSubmit" 
                                class="flex-1 bg-indigo-600 text-white font-bold py-3.5 rounded-2xl shadow-md hover:bg-indigo-700 transition-all hover:-translate-y-1 active:translate-y-0 focus:ring-4 focus:ring-indigo-200">
                                บันทึกข้อมูล
                            </button>
                            <button type="button" id="btnReset" onclick="resetForm()" class="hidden px-5 bg-slate-100 text-slate-500 font-bold py-3.5 rounded-2xl hover:bg-slate-200 transition-all">
                                ยกเลิก
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Section -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-100">
                    <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-white">
                        <h3 class="text-xl font-bold text-slate-800">รายชื่อสมาชิกทั้งหมด</h3>
                        <div class="flex items-center space-x-2">
                            <span class="flex h-3 w-3 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
                            </span>
                            <span class="text-sm font-medium text-slate-400">อัปเดตแบบ Real-time</span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">รหัส</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">ชื่อ-นามสกุล</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">คณะ</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody id="memberTable" class="divide-y divide-slate-50">
                                <!-- Data will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                    <div id="loading" class="hidden py-20 text-center">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-500 border-t-transparent"></div>
                        <p class="mt-4 text-slate-500 font-medium">กำลังโหลดข้อมูล...</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 opacity-50 text-center text-sm font-medium">
        &copy; 2024 Developed by 67700975 • Information Technology
    </footer>

    <script>
        $(document).ready(function() {
            loadMembers();

            $('#memberForm').submit(function(e) {
                e.preventDefault();
                const formData = $(this).serialize();
                const btn = $('#btnSubmit');
                
                btn.prop('disabled', true).addClass('opacity-70').text('กำลังบันทึก...');

                $.ajax({
                    url: 'action/member_action.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'สำเร็จ!',
                                text: res.message,
                                confirmButtonColor: '#4f46e5',
                                borderRadius: '1rem'
                            });
                            resetForm();
                            loadMembers();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: res.message
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong. Please try again.'
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false).removeClass('opacity-70').text($('#action').val() === 'add' ? 'บันทึกข้อมูล' : 'อัปเดตข้อมูล');
                    }
                });
            });
        });

        function loadMembers() {
            $('#loading').removeClass('hidden');
            $('#memberTable').addClass('opacity-40');
            
            $.get('action/member_action.php?fetch=1', function(data) {
                $('#memberTable').html(data);
                $('#loading').addClass('hidden');
                $('#memberTable').removeClass('opacity-40');
            });
        }

        function editMember(id, mid, name, fac) {
            $('#member_pk').val(id);
            $('#member_id').val(mid);
            $('#fullname').val(name);
            $('#faculty').val(fac);
            $('#action').val('update');
            
            $('#formTitle span:last-child').text('แก้ไขข้อมูลสมาชิก');
            $('#btnSubmit').text('อัปเดตข้อมูล').addClass('bg-amber-600 hover:bg-amber-700').removeClass('bg-indigo-600 hover:bg-indigo-700');
            $('#btnReset').removeClass('hidden');
            $('#titleIcon').addClass('bg-amber-50 text-amber-600').removeClass('bg-indigo-50 text-indigo-600');
            
            scrollToForm();
        }

        function resetForm() {
            $('#memberForm')[0].reset();
            $('#action').val('add');
            $('#member_pk').val('');
            
            $('#formTitle span:last-child').text('เพิ่มข้อมูลสมาชิก');
            $('#btnSubmit').text('บันทึกข้อมูล').addClass('bg-indigo-600 hover:bg-indigo-700').removeClass('bg-amber-600 hover:bg-amber-700');
            $('#btnReset').addClass('hidden');
            $('#titleIcon').addClass('bg-indigo-50 text-indigo-600').removeClass('bg-amber-50 text-amber-600');
        }

        // jQuery Confirm as per bonus requirement
        function deleteMember(id) {
            $.confirm({
                title: 'ยืนยันการลบ?',
                content: 'คุณต้องการลบข้อมูลสมาชิกรายนี้ออกจากระบบใช่หรือไม่? การกระทำนี้ไม่สามารถย้อนกลับได้',
                type: 'red',
                typeAnimated: true,
                icon: 'fa fa-warning',
                buttons: {
                    confirm: {
                        text: 'ลบข้อมูล',
                        btnClass: 'btn-red',
                        action: function() {
                            $.ajax({
                                url: 'action/member_action.php',
                                type: 'POST',
                                data: {action: 'delete', id: id},
                                dataType: 'json',
                                success: function(res) {
                                    loadMembers();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'ลบแล้ว!',
                                        text: 'ข้อมูลถูกลบออกจากระบบเรียบร้อย',
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                }
                            });
                        }
                    },
                    cancel: {
                        text: 'ยกเลิก',
                        action: function() {}
                    }
                }
            });
        }

        function scrollToForm() {
            document.getElementById('form-container').scrollIntoView({ behavior: 'smooth' });
            $('#member_id').focus();
        }
    </script>
</body>
</html>