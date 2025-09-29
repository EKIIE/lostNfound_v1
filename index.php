<?php
    session_start();
?>
    
    <!DOCTYPE html>
    <html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ChxrpxnLostNFound</title>
        <link rel="stylesheet" href="styles.css">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        
    <!-- bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        
	<!-- jquery -->
        <script src="https://code.jquery.com/jquery-3.7.1.js" 
            integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        
	<!-- sweetalert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- sweetalert -->

        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Welcome to CHXRPXN Lost and Found',
                    text: 'เนื่องจากทาง Line Notify ยกเลิกการให้บริการตั้งแต่วันที่ 31 มีนาคม 2568 ส่งผลให้ระบบแจ้งเตือนผ่าน Line Notify ไม่สามารถใช้งานได้ จึงขอปิดระบบชั่วคราว และจะพัฒนาระบบใหม่ในอนาคต กับระบบไหม่จาก Line Messaging API ทางผู้พัฒนาต้องขออภัยในความไม่สะดวกมา ณ ที่นี้',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                function checkEmptyValue(message, id, x) {
                    Swal.fire({
                        title: message,
                        text: "",
                        icon: x,

                        didClose: () => {
                          $('#'+id+'').focus();
                        }
                    });
                }

                $('#save').submit(function (e) { 
                    var name = $('#name').val();
                    var tel = $('#tel').val();
                    var list = $('#list').val();
                    var detail = $('#detail').val();

                    if(name == ""){
                        alertEmptyValue("Please enter your name","name",'warning');
                        return false;
                    }
                    if(tel == ""){
                        alertEmptyValue("Please enter your contact","tel",'warning');
                        return false;
                    }
                    if(list == ""){
                        alertEmptyValue("Please enter of your lose","list",'warning');
                        return false;
                    }
                    if(detail == ""){
                        alertEmptyValue("Please enter the detail","detail",'warning');
                        return false;
                    }else{
			            alertEmptyValue('Sudskla','pic','success')	
			    	    return false;
                    }

                    // console.log(name);
                    // console.log(tel);
                    // console.log(list);
                    // console.log(descript);
                });
            });
        </script>
    

    </head>
    
    <body>
        
        <!-- nevbar -->
        <div>
            <nav class="navbar navbar-light bg-light">
                <div class="navmy">
                    <a href="#" class="navbar-brand" style="color: maroon;">CHXRPXN</a>
                    <span class="navbar-brand">Lost and Found</span>
                </div>
            </nav>
        </div>
        
        <!-- nevbar -->
        
        <div class="mybg">
            <div class="griddI">
                <div>

                    <div class="text-center">
                        <h3 class="thfont mb-3">ของหายอยากได้คืน</h3>
                        <img src="media/Fx2vlKWXgAA9RBx.gif" class="Rounded" width="400">
                    </div>

                    <div class="divcenter">
                        <p>--&nbsp;&nbsp;Always With Me &nbsp;&#9829;</p>
                        <audio id="myAudio" controls autoplay>
                            <source src="media/AlwaysWithMe.mp3" type="audio/mpeg">
                        </audio>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var audio = document.getElementById('myAudio');
                                audio.play();
                            });
                        </script>

                    </div>
                        
                </div>

                    <div>
                        <div class="container mt-5">
                            <!-- <h1>CHXRPXN Lost and Found</h1> -->
                            <?php
                            if(isset($_SESSION["success"])){
                            ?>
                                <div class="alert alert-success" role="alert">
                                    <?php echo $_SESSION['success'];
                                        unset ($_SESSION['success']);
                                    ?>
                                </div>
                            <?php
                            }else if(isset($_SESSION['error'])){
                            ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo $_SESSION['error'];
                                        unset ($_SESSION['error']);
                                    ?>
                                </div>
                            <?php
                            }
                            ?>
                            
                            <form action="sendinfo.php" method="POST" enctype="multipart/form-data" id="save">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control thfont" id="name" name="name" >
                                </div>
                                <div class="mb-3">
                                    <label for="tel" class="form-label">Tel</label>
                                    <input type="number" class="form-control thfont" id="tel" name="tel">
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">List</label>
                                    <input type="text" class="form-control thfont" id="list" name="list" placeholder="รายการของหาย" >
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Detail</label>
                                    <input type="text" class="form-control thfont" id="detail" name="detail" placeholder="รายละเอียดรูปลักษณ์">
                                </div>
                                <div class="mb-3">
                                    <label for="pic" class="form-label">Picture</label>
                                    <input type="file" class="form-control thfont" id="pic" name="pic">
                                </div>
                                <div class="d-grid">
                                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                        
            </div>
        </div>
    </body>
    
    </html>