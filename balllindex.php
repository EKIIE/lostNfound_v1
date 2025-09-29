<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script type="text/javascript">
      $(document).ready(function () {
        function checkEmptyValue(message,id) {
          Swal.fire({
              title: message,
              text: "",
              icon: "warning",
              didClose:()=>{
                $('#'+id+'').focus();
              }
            });
        }

        $('#save').submit(function (e) { 
          var name=$('#name').val();
          var tel=$('#tel').val();
          var list=$('#list').val();
          var descript=$('#descript').val();

          if(name==""){
            checkEmptyValue("กรุณาระบุชื่อผู้แจ้งซ่อม","name");
            return false;
          }
          if(tel==""){
            checkEmptyValue("กรุณาระบุเบอร์โทร","tel");
            return false;
          }
          if(list==""){
            checkEmptyValue("กรุณาระบุรายการแจ้งซ้อม","list");
            return false;
          }
          if(descript==""){
            checkEmptyValue("กรุณาระบุรายละเอียดการแจ้งซ้อม","descript");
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
    <div class="container mt-5">
      <h1>ระบบแจ้งซ้อมออนไลน์ผ่าน Line notify</h1>
      <?php
        if(isset($_SESSION['success'])){
      ?>
      <script type="text/javascript">
        $(document).ready(function () {
          Swal.fire({
              title: "ส่งข้อมูลการแจ้งเตือนสำเร็จ",
              text: "",
              icon: "success",
            });
        });
      </script>
       <?php
       unset($_SESSION['success']);
        }elseif(isset($_SESSION['error'])){
      ?>
      <script type="text/javascript">
        $(document).ready(function () {
          Swal.fire({
              title: "เกิดข้อผิดพลาดในการส่ง",
              text: "",
              icon: "error",
            });
        });
      </script>
      <?php
        }
      ?>
      <hr>
<form action="sendinfo.php" method="POST" enctype="multipart/form-data" id="save">
  <div class="mb-3">
    <label for="name" class="form-label">ชื่อผู้แจ้งซ้อม</label>
    <input type="input" class="form-control" name="name" id="name">
  </div>
  <div class="mb-3">
    <label for="tel" class="form-label">เบอร์โทร</label>
    <input type="number" class="form-control" name="tel" id="tel">
  </div>
  <div class="mb-3">
    <label for="list" class="form-label">รายการแจ้งซ้อม</label>
    <input type="input" class="form-control" name="list" id="list">
  </div>
  <div class="mb-3">
    <label for="descript" class="form-label">รายละเอียดการแจ้งซ้อม</label>
    <input type="input" class="form-control" name="descript" id="descript">
  </div>
  <div class="mb-3">
    <label for="pic" class="form-label">รูปภาพ</label>
    <input type="file" class="form-control" name="pic" id="pic">
  </div>
  <div class="d-grid">
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </div>
</form>
<div>
</body>
</html>